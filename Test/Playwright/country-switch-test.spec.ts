import {Field} from '@loki-checkout/checkout-objects';
import {setupCheckout} from '@loki/setup-checkout';
import {expect, test} from '@loki/test';
import beConfig, {THEMES, withTheme} from './config/config';
import {labelText, skipIfThemeIsMissing, switchCountry} from './helpers/belgium';

for (const theme of THEMES) {
    test.describe(`country-switch (${theme})`, function () {
        test.beforeEach(async function ({page}) {
            await skipIfThemeIsMissing(page, test, theme);
        });

        test('should show Belgian street labels only for Belgium', async function ({page, context}) {
            await setupCheckout(page, context, withTheme(beConfig, theme));

            const street0Field = new Field(page, 'shipping.street0');
            const street1Field = new Field(page, 'shipping.street1');
            const street2Field = new Field(page, 'shipping.street2');

            for (let round = 0; round < 2; round++) {
                await switchCountry(page, 'shipping', 'BE');
                await expect(street0Field.getLabelLocator()).toHaveText(labelText('Street Name'));
                await expect(street1Field.getLabelLocator()).toHaveText(labelText('Housenumber'));
                await expect(street2Field.getLabelLocator()).toHaveText(labelText('Addition'));

                await switchCountry(page, 'shipping', 'US');
                await expect(street0Field.getLabelLocator().filter({hasText: labelText('Street Name')})).toHaveCount(0);
                await expect(street1Field.getLabelLocator().filter({hasText: labelText('Housenumber')})).toHaveCount(0);
                await expect(street2Field.getLabelLocator().filter({hasText: labelText('Addition')})).toHaveCount(0);
            }
        });
    });
}
