import { test, expect } from '@playwright/test';

test.describe('ksf_FA_HRM_PayGrades Pay Grade Module', () => {
  test('should load pay grade list page', async ({ page }) => {
    await page.goto('/modules/ksf_FA_HRM_PayGrades/pages/pay_grades.php');
    await expect(page.locator('h1, h2')).toContainText(/Pay Grade/i);
  });
});
