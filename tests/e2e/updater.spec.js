const fs = require("fs");
const path = require("path");
const { execFileSync } = require("child_process");
const { test, expect } = require("@playwright/test");

const WP_CONTAINER = process.env.WP_CONTAINER;
const ADDON = "surveyjs-forms-addon/surveyjs-forms-addon.php";
const ASSETS = "/wp-content/plugins/surveyjs-forms-addon/assets/";
const ICONS = { "1x": "icon-128x128.png", "2x": "icon-256x256.png", svg: "icon.svg" };

function updater(command) {
  const output = execFileSync("docker", ["exec", "-i", WP_CONTAINER, "php", "--", command], {
    input: fs.readFileSync(path.join(__dirname, "fixtures/updater.php")),
    stdio: ["pipe", "pipe", "ignore"]
  }).toString();
  return JSON.parse(output.trim().split("\n").pop());
}

test.describe("SurveyJS Forms Add-on update offer", () => {
  test.skip(!WP_CONTAINER, "Set WP_CONTAINER to the WordPress container name to fake an older add-on");

  test.afterAll(() => {
    updater("clear-base-update");
  });

  test("has the add-on icons on Dashboard > Updates and in the plugin details", async ({ page, request, baseURL }) => {
    const result = updater("offer-addon-update");
    const expected = Object.fromEntries(Object.entries(ICONS).map(([size, file]) => [size, `${baseURL}${ASSETS}${file}`]));
    expect(result.offer).toEqual({ new_version: "99.0.0", icons: expected });
    expect(result.details).toEqual(expected);

    for (const url of Object.values(expected)) {
      const response = await request.get(url);
      expect(response.status(), url).toBe(200);
    }

    await page.goto("/wp-admin/update-core.php");
    const icon = page.locator(`#update-plugins-table tr:has(input[value="${ADDON}"]) img.plugin-icon`);
    await expect(icon).toHaveAttribute("src", expected.svg);
    await expect.poll(() => icon.evaluate(img => img.complete && img.naturalWidth > 0)).toBe(true);
  });
});
