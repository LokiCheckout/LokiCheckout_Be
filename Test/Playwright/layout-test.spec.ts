import {Field} from '@loki-checkout/checkout-objects';
import {setupCheckout} from '@loki/setup-checkout';
import {expect, test} from '@loki/test';
import beConfig, {LAYOUT_THEMES, withTheme} from './config/config';
import {skipIfThemeIsMissing, switchCountry} from './helpers/belgium';

for (const theme of LAYOUT_THEMES) {
    test.describe(`layout (${theme})`, function () {
        test.use({viewport: {width: 1280, height: 900}});

        test('should apply the Belgian grid to the shipping address', async function ({page, context}) {
            await skipIfThemeIsMissing(page, test, theme);
            await setupCheckout(page, context, withTheme(beConfig, theme, {
                config: {
                    'loki_checkout/general/theme': 'default',
                },
            }));
            await switchCountry(page, 'shipping', 'BE');

            const street0 = new Field(page, 'shipping.street0').getLocator();
            const street1 = new Field(page, 'shipping.street1').getLocator();
            const street2 = new Field(page, 'shipping.street2').getLocator();
            const postcode = new Field(page, 'shipping.postcode').getLocator();
            const city = new Field(page, 'shipping.city').getLocator();
            const country = new Field(page, 'shipping.country_id').getLocator();

            await expect(async () => {
                const street0Box = await street0.boundingBox();
                const street1Box = await street1.boundingBox();
                const street2Box = await street2.boundingBox();
                const postcodeBox = await postcode.boundingBox();
                const cityBox = await city.boundingBox();
                const countryBox = await country.boundingBox();
                for (const box of [street0Box, street1Box, street2Box, postcodeBox, cityBox, countryBox]) {
                    expect(box).not.toBeNull();
                }

                expect(Math.abs(street0Box!.y - street1Box!.y)).toBeLessThan(2);
                expect(Math.abs(street1Box!.y - street2Box!.y)).toBeLessThan(2);
                expect(street1Box!.x).toBeGreaterThan(street0Box!.x + street0Box!.width - 1);
                expect(street2Box!.x).toBeGreaterThan(street1Box!.x + street1Box!.width - 1);
                expect(Math.abs(street1Box!.width - street2Box!.width)).toBeLessThan(2);
                expect(street1Box!.width).toBeLessThan(street0Box!.width * 0.75);

                expect(Math.abs(postcodeBox!.y - cityBox!.y)).toBeLessThan(2);
                expect(cityBox!.x).toBeGreaterThan(postcodeBox!.x + postcodeBox!.width - 1);
                expect(cityBox!.width).toBeGreaterThan(postcodeBox!.width * 2);

                expect(countryBox!.width).toBeGreaterThan(cityBox!.width);
            }).toPass();
        });
    });
}
