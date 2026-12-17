<?php
/**
 * Bixtron catalogue structure, taken from the client's "BSH Website Adjustments" sheet (Dec 2026):
 * Products, Installations, S.H.E.Q and Industries served. The menu, home page, landing pages,
 * chat and the shop seeding script (tools/seed-catalog.php) all read from here.
 *
 * @package HelloElementorPip
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Product lines. 'cat' is the WooCommerce category slug ('' = landing page 'page').
 * 'items' are the enquiry products: key => array( name, sentence, extra category slug ).
 */
function bx_product_lines() {
    return array(
        'ppe' => array(
            'name'  => 'PPE',
            'long'  => 'Personal Protective Equipment',
            'blurb' => 'Head, eye, hearing, respiratory, hand, foot and height protection, work and medical clothing.',
            'cat'   => '',
            'page'  => 'ppe',
            'icon'  => 'ppe',
            'items' => array(),
        ),
        'loto' => array(
            'name'  => 'LOTO',
            'long'  => 'Lockout / Tagout',
            'blurb' => 'Lockout and tagout supplies that keep equipment isolated while people work on it.',
            'cat'   => 'lockout-loto-supplies',
            'icon'  => 'loto',
            'items' => array(
                'loto' => array( 'LOTO Station', 'Wall-mounted lockout station that keeps padlocks, hasps and tags where the work happens.', '' ),
                'loto-accessories' => array( 'LOTO Accessories', 'Padlocks, hasps, tags, breaker and valve lockouts for isolating energy sources.', '' ),
            ),
        ),
        'showers' => array(
            'name'  => 'Eye Wash Stations & Emergency Showers',
            'long'  => 'Eye Wash Stations & Emergency Showers',
            'blurb' => 'Supply, installation and servicing of eye wash stations, safety showers and combined units.',
            'cat'   => 'emergency-safety-showers-eye-wash-stations',
            'icon'  => 'shower',
            'items' => array(
                'drench-single' => array( 'Single Head Drench Hose', 'Hand-held drench hose with a single spray head.', 'drench-hose' ),
                'drench-double' => array( 'Double Head Drench Hose', 'Hand-held drench hose with two spray heads for both eyes.', 'drench-hose' ),
                'shower' => array( 'Ceiling Mount Emergency Shower', 'Ceiling-mounted drench shower with a pull handle.', 'emergency-showers' ),
                'shower-wall' => array( 'Wall Mount Emergency Shower', 'Wall-mounted drench shower for corridors and work areas.', 'emergency-showers' ),
                'eyewash' => array( 'Wall Mount Eye Wash', 'Wall-mounted eye wash basin with push-plate operation.', 'eyewash-stations' ),
                'eyewash-bottle' => array( 'Eye Wash Bottle Station', 'Bottled eye wash station for places without plumbing.', 'eyewash-stations' ),
                'eyewash-pedestal' => array( 'Pedestal Eye Wash', 'Floor-standing eye wash on a pedestal.', 'eyewash-stations' ),
                'combined' => array( 'Combined Emergency Shower and Eye Wash', 'A single unit with both a drench shower and an eye wash.', 'emergency-showers' ),
            ),
        ),
        'fire' => array(
            'name'  => 'Fire Safety Equipment',
            'long'  => 'Fire Safety Equipment',
            'blurb' => 'Extinguishers, alarm systems and suppression, with installation, maintenance and supply.',
            'cat'   => 'fire-safety-equipment',
            'icon'  => 'fire',
            'items' => array(
                'extinguisher' => array( 'Fire Extinguishers', 'CO2, foam, powder and water extinguishers for the fire classes on your site.', '' ),
                'suppression' => array( 'Fire Suppression Systems', 'Fixed suppression systems for high-risk rooms and equipment.', '' ),
                'alarm' => array( 'Conventional Fire Alarm System', 'Zoned detection and alarm panels with call points, detectors and sounders.', '' ),
                'alarm-addressable' => array( 'Addressable Fire Alarm System', 'Addressable panels that identify exactly which device raised the alarm.', '' ),
            ),
        ),
        'firstaid' => array(
            'name'  => 'First Aid Kits',
            'long'  => 'First Aid Kits',
            'blurb' => 'First aid kits with installation and refilling.',
            'cat'   => 'first-aid-supplies',
            'icon'  => 'firstaid',
            'items' => array(
                'firstaid-home' => array( 'Home Use First Aid Kit', 'Compact first aid kit for the home.', '' ),
                'firstaid-vehicle' => array( 'Vehicle and Travel First Aid Kit', 'Portable first aid kit for vehicles and travel.', '' ),
                'firstaid' => array( 'Workplace First Aid Kit', 'Workplace first aid kits and cabinets, supplied, installed and refilled.', '' ),
                'firstaid-trauma' => array( 'Trauma First Aid Kit', 'Trauma kit for serious injuries and emergency response teams.', '' ),
            ),
        ),
        'spill' => array(
            'name'  => 'Spill Containment',
            'long'  => 'Spill Containment',
            'blurb' => 'Supplies for containing and cleaning up chemical and oil spills.',
            'cat'   => 'spill-containment-supplies',
            'icon'  => 'spill',
            'items' => array(
                'spill' => array( 'Chemical Spill Kits', 'Absorbents, socks and protective items for chemical spills.', '' ),
                'spill-bio' => array( 'Biohazard Spill Kits', 'Kits for cleaning up blood and other biological spills.', '' ),
                'spill-oil' => array( 'Oil Spill Kits', 'Oil-only absorbents and socks for fuel and oil spills.', '' ),
            ),
        ),
        'monitoring' => array(
            'name'  => 'HSE Monitoring & Measuring Devices',
            'long'  => 'HSE Monitoring & Measuring Devices',
            'blurb' => 'Gas detectors, noise meters, temperature monitors, rapid test kits, breathalyzers and dataloggers.',
            'cat'   => 'hse-monitoring-devices',
            'icon'  => 'gas',
            'items' => array(
                'gas-fixed' => array( 'Fixed Gas Detectors', 'Fixed-point gas detection with audible and visual alarms.', 'gas-detection' ),
                'gas' => array( 'Portable Gas Detectors', 'Portable detectors for toxic, flammable and oxygen hazards.', 'gas-detection' ),
                'rapidtest' => array( 'Rapid Test Kits', 'Rapid test strips and screening kits.', 'drugs-alcohol-testing' ),
                'datalogger' => array( 'Data Loggers', 'Loggers that record temperature, humidity and other readings over time.', '' ),
                'temperature' => array( 'Temperature Monitoring Devices', 'Thermometers and monitors for stores, processes and work areas.', '' ),
                'noise' => array( 'Noise Meters', 'Sound level meters for workplace noise surveys.', '' ),
                'breathalyzer' => array( 'Breathalyzers', 'Breath alcohol testers for fitness-for-work checks.', 'drugs-alcohol-testing' ),
            ),
        ),
        'lab' => array(
            'name'  => 'Lab Equipment',
            'long'  => 'Laboratory Equipment',
            'blurb' => 'Fume hoods, biosafety cabinets and laminar flow cabinets, supplied and installed.',
            'cat'   => 'lab-equipment',
            'icon'  => 'fumehood',
            'items' => array(
                'bsc1' => array( 'Class I Biosafety Cabinet', 'Protects the operator and the room while handling biological agents.', 'biosafety-cabinets' ),
                'bsc' => array( 'Class II Biosafety Cabinet', 'Protects the operator, the sample and the room.', 'biosafety-cabinets' ),
                'bsc3' => array( 'Class III Biosafety Cabinet', 'Fully enclosed glovebox cabinet for the highest level of containment.', 'biosafety-cabinets' ),
                'fumehood' => array( 'Ducted Fume Hood', 'Ducted fume hood that exhausts chemical fumes out of the building.', 'fume-hoods' ),
                'ductless' => array( 'Ductless Fume Hood', 'Filtered fume hood for places where ducting is not practical.', 'fume-hoods' ),
                'laminar' => array( 'Laminar Flow Cabinet', 'Clean-air cabinet for contamination-sensitive work.', '' ),
            ),
        ),
        'electrical' => array(
            'name'  => 'Electrical Safety Equipment',
            'long'  => 'Electrical Safety Equipment',
            'blurb' => 'Tool storage, live-line tools, voltage detection, earthing and insulating mats.',
            'cat'   => 'electrical-safety-equipment',
            'icon'  => 'electrical',
            'items' => array(
                'mats' => array( 'Electrical Insulation Mats', 'Insulating rubber floor matting for switch rooms and panels.', 'insulated-electrical-mats' ),
                'stools' => array( 'Insulation Stools', 'Insulating stools for work on electrical panels and switchgear.', '' ),
                'storage' => array( 'Electrical Storage Cabinets', 'Storage and management cabinets for electrical safety tools.', '' ),
                'earthing' => array( 'Grounding and Earthing Equipment', 'Portable earthing sets and grounding accessories.', '' ),
                'liveline' => array( 'Live-Line Operation Tools', 'Insulated tools for work on or near energised lines.', '' ),
                'voltage' => array( 'Voltage Detection Instruments', 'Testers and detectors that confirm whether a conductor is live.', '' ),
            ),
        ),
    );
}

/** PPE groups added from the client's notes: category slug => name, blurb, items. */
function bx_ppe_groups() {
    return array(
        'hand-protection' => array( 'name' => 'Hand Protection', 'blurb' => 'Industrial, chemical, welding, electrical, examination and riding gloves, plus elbow caps.', 'items' => array(
            'gloves-industrial' => array( 'Industrial Safety Gloves', 'Impact and general-purpose work gloves.' ),
            'gloves-chemical' => array( 'Chemical Resistant Gloves', 'Gauntlet gloves for handling chemicals and oils.' ),
            'gloves-welding' => array( 'Welding Gloves', 'Leather gauntlets against heat and sparks.' ),
            'gloves-electrical' => array( 'Electrical Insulating Gloves', 'Insulating rubber gloves for electrical work.' ),
            'gloves-medical' => array( 'Examination Gloves', 'Disposable latex and nitrile gloves.' ),
            'gloves-riding' => array( 'Riding Gloves', 'Reinforced gloves for riders.' ),
            'elbow' => array( 'Elbow Caps', 'Elbow protectors for impact and abrasion.' ),
        ) ),
        'foot-protection' => array( 'name' => 'Foot Protection', 'blurb' => 'Safety boots, gumboots, crocs and knee guards.', 'items' => array(
            'boots' => array( 'Safety Boots', 'Safety footwear with protective toe caps.' ),
            'gumboots' => array( 'Gumboots', 'Waterproof boots for wet and dirty areas.' ),
            'crocs' => array( 'Crocs (Medical Clogs)', 'Easy-clean clogs for hospitals, labs and kitchens.' ),
            'knee' => array( 'Knee Guards', 'Knee protectors for kneeling work and riding.' ),
        ) ),
        'medical-clothing' => array( 'name' => 'Medical Clothing', 'blurb' => 'Scrubs and gowns for hospitals and laboratories.', 'items' => array(
            'scrubs' => array( 'Medical Scrubs', 'Disposable and re-usable scrubs.' ),
            'gowns' => array( 'Surgical Gowns', 'Disposable and re-usable surgical gowns.' ),
        ) ),
    );
}

/** Installation and maintenance services (the "Installations" menu). */
function bx_installations() {
    return array(
        'lab-equipment'     => array( 'name' => 'Lab Equipment', 'icon' => 'fumehood', 'title' => 'Fume hoods, biosafety and laminar flow cabinets', 'text' => 'Supply and installation of fume hoods, biosafety cabinets and laminar flow cabinets for laboratories and research centres.' ),
        'fire-safety'       => array( 'name' => 'Fire Safety Equipment', 'icon' => 'fire', 'title' => 'Extinguishers, alarm and suppression systems', 'text' => 'Supply, installation and maintenance of fire extinguishers, fire alarm systems and suppression systems.' ),
        'hse-monitoring'    => array( 'name' => 'HSE Monitoring Devices', 'icon' => 'gas', 'title' => 'Gas detectors, meters and monitors', 'text' => 'Installation of gas detection, noise, temperature and data logging devices.' ),
        'first-aid'         => array( 'name' => 'First Aid Kits', 'icon' => 'firstaid', 'title' => 'First aid installation and refilling', 'text' => 'Installation of first aid kits and cabinets, with refilling so they stay stocked.' ),
        'eye-wash-showers'  => array( 'name' => 'Eye Wash Stations & Emergency Showers', 'icon' => 'shower', 'title' => 'Supply, installation and servicing', 'text' => 'Supply, installation and servicing of eye wash stations, emergency showers and combined shower and eye wash units.' ),
        'ventilation'       => array( 'name' => 'Mechanical Ventilation', 'icon' => 'ventilation', 'title' => 'Mechanical ventilation installations', 'text' => 'Mechanical ventilation installations for work areas, laboratories and process spaces.' ),
        'electrical-safety' => array( 'name' => 'Electrical Safety Equipment', 'icon' => 'electrical', 'title' => 'Storage, detection, earthing and matting', 'text' => 'Installation of electrical tool storage, earthing equipment and insulating rubber mats.' ),
    );
}

/** S.H.E.Q services. */
function bx_sheq() {
    return array(
        'dosh-audits'        => array( 'name' => 'DOSH Audits', 'icon' => 'audit', 'text' => 'Statutory occupational safety and health audits and risk assessments for the Directorate of Occupational Safety and Health Services (DOSH) requirements.' ),
        'dosh-trainings'     => array( 'name' => 'DOSH Trainings', 'icon' => 'training', 'text' => 'Statutory occupational safety and health trainings for your teams and safety committees.' ),
        'iso-certifications' => array( 'name' => 'ISO Certifications', 'icon' => 'iso', 'text' => 'Preparing and supporting organisations through ISO certification, including quality, environmental and occupational health and safety management systems.' ),
    );
}

/** Industries served. */
function bx_industries() {
    return array( 'Healthcare', 'Manufacturing', 'Processing', 'Storage', 'Mining', 'Pharmaceuticals', 'Transport and Logistics', 'Construction', 'Packaging', 'Hotel', 'Aviation', 'Oil and Gas' );
}

function bx_line_url( $line ) {
    if ( '' === $line['cat'] ) {
        return home_url( '/' . $line['page'] . '/' );
    }
    if ( taxonomy_exists( 'product_cat' ) ) {
        $t = get_term_by( 'slug', $line['cat'], 'product_cat' );
        if ( $t ) {
            $u = get_term_link( $t );
            if ( ! is_wp_error( $u ) ) {
                return $u;
            }
        }
    }
    return home_url( '/shop/' );
}

/** Photo for a line/service (supplied by the client), by icon key. */
function bx_photo_url( $icon ) {
    $key = 'alarm' === $icon ? 'fire' : $icon;
    if ( is_file( PIP_THEME_DIR . '/assets/images/catalog/photos/' . $key . '.jpg' ) ) {
        return pip_asset( 'images/catalog/photos/' . $key . '.jpg' );
    }
    return bx_icon_url( $icon );
}

/** Illustration for a line/service (our own drawings, assets/images/catalog). */
function bx_icon_url( $icon ) {
    return pip_asset( 'images/catalog/' . $icon . '.svg' );
}

/** Share control: native share sheet where available, otherwise a small menu (see pip-theme.js). */
function bx_share_button( $url, $title, $label = 'Share' ) {
    return '<button type="button" class="bx-share" data-url="' . esc_url( $url ) . '" data-title="' . esc_attr( wp_strip_all_tags( $title ) ) . '" aria-haspopup="true" aria-expanded="false">'
        . '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M18 16a3 3 0 00-2.4 1.2l-6.7-3.4a3 3 0 000-1.6l6.7-3.4A3 3 0 1015 7l.1.8-6.7 3.4a3 3 0 100 4.600l6.7 3.4L15 20a3 3 0 103-4z"/></svg>'
        . '<span>' . esc_html( $label ) . '</span></button>';
}
