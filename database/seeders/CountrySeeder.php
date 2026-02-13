<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $africa = ['Algeria', 'Angola', 'Benin', 'Botswana', 'British Indian Ocean Territory', 'Burkina Faso', 'Burundi', 'Cameroon', 'Cape Verde', 'Central African Republic', 'Chad', 'Comoros', 'Congo', 'Democratic Republic of the Congo', 'Cote D\'Ivoire (Ivory Coast)', 'Djibouti', 'Egypt', 'Equatorial Guinea', 'Eritrea', 'Ethiopia', 'French Southern Territories', 'Gabon', 'The Gambia', 'Ghana', 'Guinea', 'Guinea-Bissau', 'Kenya', 'Lesotho', 'Liberia', 'Libya', 'Madagascar', 'Malawi', 'Mali', 'Mauritania', 'Mauritius', 'Mayotte', 'Morocco', 'Mozambique', 'Namibia', 'Niger', 'Nigeria', 'Reunion', 'Rwanda', 'Saint Helena', 'Sao Tome and Principe', 'Senegal', 'Seychelles', 'Sierra Leone', 'Somalia', 'South Africa', 'South Sudan', 'Sudan', 'Swaziland', 'Tanzania', 'Togo', 'Tunisia', 'Uganda', ' Western Sahara', 'Zambia', 'Zimbabwe'];

        $americas = ['Anguilla', 'Antigua And Barbuda', 'Argentina', 'Aruba', 'The Bahamas', 'Barbados', 'Belize', 'Bermuda', 'Bolivia', 'Brazil', 'Canada', 'Cayman Islands', 'Chile', 'Colombia', 'Costa Rica', 'Cuba', 'Dominica', ' Dominican Republic', 'Ecuador', 'El Salvador', ' Falkland Islands', 'French Guiana', 'Greenland', 'Grenada', 'Guadeloupe', 'Guatemala', 'Guyana', 'Haiti', 'Honduras', 'Jamaica', 'Martinique', 'Mexico', 'Montserrat', 'Bonaire', 'Sint Eustatius and Saba', 'Nicaragua', 'Panama', 'Paraguay', 'Peru', 'Puerto Rico', ' Saint Kitts And Nevis', ' Saint Lucia', ' Saint Pierre and Miquelon', 'Saint Vincent And The Grenadines', 'Saint-Barthelemy', ' Saint-Martin (French part)', 'South Georgia', 'Suriname', ' Trinidad And Tobago', ' Turks And Caicos Islands', 'United States', 'United States Minor Outlying Islands', 'Uruguay', 'Venezuela', 'Virgin Islands (British)', 'Virgin Islands (US)', 'Curaçao', 'Sint Maarten (Dutch part)'];

        $asia = ['Afghanistan', 'Armenia', 'Azerbaijan', 'Bahrain', 'Bangladesh', 'Bhutan', 'Brunei', 'Cambodia', 'China', 'East Timor', 'Georgia', 'Hong Kong S.A.R.', 'India', 'Indonesia', 'Iran', 'Iraq', 'Israel', 'Japan', 'Jordan', 'Kazakhstan', 'North Korea', 'South Korea', 'Kuwait', 'Kyrgyzstan', 'Laos', 'Lebanon', 'Macau S.A.R.', 'Malaysia', 'Maldives', 'Mongolia', 'Myanmar', 'Nepal', 'Oman', 'Pakistan', 'Palestinian Territory Occupied', 'Philippines', 'Qatar', 'Saudi Arabia', 'Singapore', 'Sri Lanka', 'Syria', 'Taiwan', 'Tajikistan', 'Thailand', 'Turkey', 'Turkmenistan', 'United Arab Emirates', 'Uzbekistan', 'Vietnam', 'Yemen'];

        $europe = ['Aland Islands', 'Albania', 'Andorra', 'Austria', 'Belarus', 'Belgium', 'Bosnia and Herzegovina', 'Bulgaria', 'Croatia', 'Cyprus', ' Czech Republic', 'Denmark', 'Estonia', 'Faroe Islands', 'Finland', 'France', 'Germany', 'Gibraltar', 'Greece', 'Guernsey and Alderney', 'Hungary', 'Iceland', 'Ireland', 'Italy', 'Jersey', 'Latvia', 'Liechtenstein', 'Lithuania', 'Luxembourg', 'Macedonia', 'Malta', 'Man (Isle of)', 'Moldova', 'Monaco', 'Montenegro', 'Netherlands', 'Norway', 'Poland', 'Portugal', 'Romania', 'Russia', ' San Marino', 'Serbia', 'Slovakia', 'Slovenia', 'Spain', 'Svalbard And Jan Mayen Islands', 'Sweden', 'Switzerland', 'Ukraine', 'United Kingdom', 'Vatican City State (Holy See)', 'Kosovo'];

        $rest_of_world = ['Bouvet Island', 'Heard Island and McDonald Islands', 'American Samoa', 'Australia', 'Christmas Island', 'Cocos (Keeling) Islands', 'Cook Islands', 'Fiji Islands', 'French Polynesia', 'Guam', 'Kiribati', 'Marshall Islands', 'Micronesia', 'Nauru', 'New Caledonia, New Zealand', 'Niue', 'Norfolk Island', 'Northern Mariana Islands', 'Palau', 'Papua new Guinea', 'Pitcairn Island', 'Samoa', ' Solomon Islands', 'Tokelau', 'Tonga', 'Tuvalu', 'Vanuatu', ' Wallis And Futuna Islands', 'Antarctica'];


        if ($africa) {
            foreach ($africa as $region) {
                Country::create([
                    'region_id' => 1,
                    'name' => $region,
                    'standard' => 40.00,
                    'express' => 50.00
                ]);
            }
        }

        if ($americas) {
            foreach ($americas as $region) {
                Country::create([
                    'region_id' => 2,
                    'name' => $region,
                    'standard' => 15.00,
                    'express' => 25.00
                ]);
            }
        }

        if ($asia) {
            foreach ($asia as $region) {
                Country::create([
                    'region_id' => 3,
                    'name' => $region,
                    'standard' => 30.00,
                    'express' => 40.00
                ]);
            }
        }

        if ($europe) {
            foreach ($europe as $region) {
                Country::create([
                    'region_id' => 4,
                    'name' => $region,
                    'standard' => 25.00,
                    'express' => 35.00
                ]);
            }
        }

        if ($rest_of_world) {
            foreach ($rest_of_world as $region) {
                Country::create([
                    'region_id' => 5,
                    'name' => $region,
                    'standard' => 50.00,
                    'express' => 60.00
                ]);
            }
        }
    }
}
