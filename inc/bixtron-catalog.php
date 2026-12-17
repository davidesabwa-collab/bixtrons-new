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
            'blurb' => 'Head, eye, hearing, respiratory, height safety and protective clothing.',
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
                'loto' => array( 'Lockout / Tagout (LOTO) Kits and Supplies', 'Lockout devices, padlocks and tags for isolating energy sources during maintenance.', '' ),
            ),
        ),
        'showers' => array(
            'name'  => 'Eye Wash Stations & Emergency Showers',
            'long'  => 'Eye Wash Stations & Emergency Showers',
            'blurb' => 'Supply, installation and servicing of eye wash stations, safety showers and combined units.',
            'cat'   => 'emergency-safety-showers-eye-wash-stations',
            'icon'  => 'shower',
            'items' => array(
                'eyewash'  => array( 'Eye Wash Stations', 'Wall-mounted, pedestal and portable eye wash stations.', 'eyewash-stations' ),
                'shower'   => array( 'Emergency Safety Showers', 'Drench showers for areas where chemicals or heat are handled.', 'emergency-showers' ),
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
                'extinguisher' => array( 'Fire Extinguishers', 'Portable and trolley extinguishers for the fire classes on your site.', '' ),
                'alarm'        => array( 'Fire Alarm Systems', 'Detection and alarm systems, supplied and installed.', '' ),
                'suppression'  => array( 'Fire Suppression Systems', 'Fixed suppression systems for high-risk rooms and equipment.', '' ),
            ),
        ),
        'firstaid' => array(
            'name'  => 'First Aid Kits',
            'long'  => 'First Aid Kits',
            'blurb' => 'First aid kits with installation and refilling.',
            'cat'   => 'first-aid-supplies',
            'icon'  => 'firstaid',
            'items' => array(
                'firstaid' => array( 'First Aid Kits', 'Workplace first aid kits and cabinets, supplied, installed and refilled.', '' ),
            ),
        ),
        'spill' => array(
            'name'  => 'Spill Containment',
            'long'  => 'Spill Containment',
            'blurb' => 'Supplies for containing and cleaning up chemical and oil spills.',
            'cat'   => 'spill-containment-supplies',
            'icon'  => 'spill',
            'items' => array(
                'spill' => array( 'Spill Containment Supplies', 'Spill kits, absorbents and containment for chemicals and oils.', '' ),
            ),
        ),
        'monitoring' => array(
            'name'  => 'HSE Monitoring & Measuring Devices',
            'long'  => 'HSE Monitoring & Measuring Devices',
            'blurb' => 'Gas detectors, noise meters, temperature monitors, rapid test kits, breathalyzers and dataloggers.',
            'cat'   => 'hse-monitoring-devices',
            'icon'  => 'gas',
            'items' => array(
                'gas'          => array( 'Gas Detectors', 'Portable and fixed gas detection for toxic, flammable and oxygen hazards.', 'gas-detection' ),
                'noise'        => array( 'Noise Meters', 'Sound level meters and dosimeters for workplace noise surveys.', '' ),
                'temperature'  => array( 'Temperature Monitors', 'Thermometers and monitors for stores, processes and work areas.', '' ),
                'rapidtest'    => array( 'Rapid Test Kits', 'Rapid screening kits, including drugs and alcohol testing.', 'drugs-alcohol-testing' ),
                'breathalyzer' => array( 'Breathalyzers', 'Breath alcohol testers for fitness-for-work checks.', 'drugs-alcohol-testing' ),
                'datalogger'   => array( 'Data Loggers', 'Loggers that record temperature, humidity and other readings over time.', '' ),
            ),
        ),
        'lab' => array(
            'name'  => 'Lab Equipment',
            'long'  => 'Laboratory Equipment',
            'blurb' => 'Fume hoods, biosafety cabinets and laminar flow cabinets, supplied and installed.',
            'cat'   => 'lab-equipment',
            'icon'  => 'fumehood',
            'items' => array(
                'fumehood' => array( 'Fume Hoods', 'Ducted and ductless fume hoods for chemical handling.', 'fume-hoods' ),
                'bsc'      => array( 'Biosafety Cabinets', 'Biological safety cabinets for protecting the operator, sample and room.', 'biosafety-cabinets' ),
                'laminar'  => array( 'Laminar Flow Cabinets', 'Clean-air benches for contamination-sensitive work.', '' ),
            ),
        ),
        'electrical' => array(
            'name'  => 'Electrical Safety Equipment',
            'long'  => 'Electrical Safety Equipment',
            'blurb' => 'Tool storage, live-line tools, voltage detection, earthing and insulating mats.',
            'cat'   => 'electrical-safety-equipment',
            'icon'  => 'electrical',
            'items' => array(
                'storage'  => array( 'Electrical Tool Storage and Equipment Management', 'Storage and management for electrical safety tools and equipment.', '' ),
                'liveline' => array( 'Live-Line Operation Tools', 'Insulated tools for work on or near energised lines.', '' ),
                'voltage'  => array( 'Voltage Detection Instruments', 'Testers and detectors that confirm whether a conductor is live.', '' ),
                'earthing' => array( 'Grounding and Earthing Equipment', 'Portable earthing sets and grounding accessories.', '' ),
                'mats'     => array( 'Electrical Insulating Rubber Mats', 'Insulating floor matting for switch rooms and panels.', 'insulated-electrical-mats' ),
            ),
        ),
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
    return array( 'Healthcare', 'Manufacturing', 'Processing', 'Storage', 'Mining', 'Pharmaceuticals', 'Logistics', 'Transport', 'Construction', 'Packaging', 'Hotel', 'Aviation', 'Oil and Gas' );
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
