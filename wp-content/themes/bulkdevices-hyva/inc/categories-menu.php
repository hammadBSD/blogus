<?php
/**
 * Static category tree for blog megamenu (snapshot from Magento GraphQL).
 * Update manually or regenerate when the store catalog changes.
 */

if (!defined('ABSPATH')) {
    exit;
}

function bdus_static_category_menu(): array
{
    return [
    [
        'name' => 'Memory',
        'path' => 'memory',
        'children' => [
            [
                'name' => 'Memory Classification',
                'path' => 'memory/memory-classification',
                'children' => [
                    [
                        'name' => 'Cache Memory',
                        'path' => 'memory/memory-classification/cache-memory',
                    ],
                    [
                        'name' => 'Memory Boards',
                        'path' => 'memory/memory-classification/memory-boards',
                    ],
                    [
                        'name' => 'Server Memory',
                        'path' => 'memory/memory-classification/server-memory',
                    ],
                    [
                        'name' => 'Desktop Memory',
                        'path' => 'memory/memory-classification/desktop-memory',
                    ],
                    [
                        'name' => 'Rambus Memory (RDRAM)',
                        'path' => 'memory/memory-classification/rambus-memory-rdram',
                    ],
                    [
                        'name' => 'Network Memory',
                        'path' => 'memory/memory-classification/network-memory',
                    ],
                    [
                        'name' => 'Printer Memory',
                        'path' => 'memory/memory-classification/printer-memory',
                    ],
                    [
                        'name' => 'RAID Controller Memory',
                        'path' => 'memory/memory-classification/raid-controller-memory',
                    ],
                    [
                        'name' => 'Laptop Memory',
                        'path' => 'memory/memory-classification/laptop-memory',
                    ],
                    [
                        'name' => 'Flash Memory',
                        'path' => 'memory/memory-classification/flash-memory',
                    ],
                    [
                        'name' => 'Miscellaneous',
                        'path' => 'memory/memory-classification/miscellaneous',
                    ],
                    [
                        'name' => 'Video Memory',
                        'path' => 'memory/memory-classification/video-memory',
                    ],
                ],
            ],
        ],
    ],
    [
        'name' => 'Storage Devices',
        'path' => 'storage-devices',
        'children' => [
            [
                'name' => 'Storage Peripherals',
                'path' => 'storage-devices/storage-peripherals',
                'children' => [
                    [
                        'name' => 'Cache Battery',
                        'path' => 'storage-devices/storage-peripherals/cache-battery',
                    ],
                    [
                        'name' => 'Fiber Channel Controller',
                        'path' => 'storage-devices/storage-peripherals/fiber-channel-controller',
                    ],
                    [
                        'name' => 'SCSI Controller',
                        'path' => 'storage-devices/storage-peripherals/scsi-controller',
                    ],
                    [
                        'name' => 'SAS & SATA Controller',
                        'path' => 'storage-devices/storage-peripherals/sas-sata-controller',
                    ],
                    [
                        'name' => 'SSD & HDD Accessories',
                        'path' => 'storage-devices/storage-peripherals/ssd-hdd-accessories',
                    ],
                    [
                        'name' => 'Hard Drive Enclosures',
                        'path' => 'storage-devices/storage-peripherals/hard-drive-enclosures',
                    ],
                    [
                        'name' => 'I & O Accelerator Cards',
                        'path' => 'storage-devices/storage-peripherals/i-o-accelerator-cards',
                    ],
                ],
            ],
            [
                'name' => 'External Storage',
                'path' => 'storage-devices/external-storage',
                'children' => [
                    [
                        'name' => 'External Hard Drive',
                        'path' => 'storage-devices/external-storage/external-hard-drive',
                    ],
                    [
                        'name' => 'USB Flash Drive',
                        'path' => 'storage-devices/external-storage/usb-flash-drive',
                    ],
                ],
            ],
            [
                'name' => 'Enterprise Storage',
                'path' => 'storage-devices/enterprise-storage',
                'children' => [
                    [
                        'name' => 'Network Attached Storage (NAS)',
                        'path' => 'storage-devices/enterprise-storage/network-attached-storage-nas',
                    ],
                    [
                        'name' => 'Storage Array Network (SAN)',
                        'path' => 'storage-devices/enterprise-storage/storage-array-network-san',
                    ],
                ],
            ],
            [
                'name' => 'Internal Storage',
                'path' => 'storage-devices/internal-storage',
                'children' => [
                    [
                        'name' => 'Printer Hard Drive',
                        'path' => 'storage-devices/internal-storage/printer-hard-drive',
                    ],
                    [
                        'name' => 'Laptop Hard Drive',
                        'path' => 'storage-devices/internal-storage/laptop-hard-drive',
                    ],
                    [
                        'name' => 'Desktop Hard Drive',
                        'path' => 'storage-devices/internal-storage/desktop-hard-drive',
                    ],
                    [
                        'name' => 'Server Hard Drive',
                        'path' => 'storage-devices/internal-storage/server-hard-drive',
                    ],
                    [
                        'name' => 'Solid State Drives',
                        'path' => 'storage-devices/internal-storage/solid-state-drives',
                    ],
                ],
            ],
            [
                'name' => 'Back-up Drives',
                'path' => 'storage-devices/back-up-drives',
                'children' => [
                    [
                        'name' => 'Tape Drives',
                        'path' => 'storage-devices/back-up-drives/tape-drives',
                    ],
                    [
                        'name' => 'Tape Autoloders',
                        'path' => 'storage-devices/back-up-drives/tape-autoloders',
                    ],
                    [
                        'name' => 'Other Media',
                        'path' => 'storage-devices/back-up-drives/other-media',
                    ],
                    [
                        'name' => 'LTO Media',
                        'path' => 'storage-devices/back-up-drives/lto-media',
                    ],
                    [
                        'name' => 'Tape Libraries & Autoloaders',
                        'path' => 'storage-devices/back-up-drives/tape-libraries-autoloaders',
                    ],
                    [
                        'name' => 'Tape Cartridges',
                        'path' => 'storage-devices/back-up-drives/tape-cartridges',
                    ],
                    [
                        'name' => 'Tape Media',
                        'path' => 'storage-devices/back-up-drives/tape-media',
                    ],
                ],
            ],
            [
                'name' => 'Optical Drives & Burners',
                'path' => 'storage-devices/optical-drives-burners',
                'children' => [
                    [
                        'name' => 'Blu-ray Drives',
                        'path' => 'storage-devices/optical-drives-burners/blu-ray-drives',
                    ],
                    [
                        'name' => 'CD & DVD Burners',
                        'path' => 'storage-devices/optical-drives-burners/cd-dvd-burners',
                    ],
                    [
                        'name' => 'CD Drives',
                        'path' => 'storage-devices/optical-drives-burners/cd-drives',
                    ],
                    [
                        'name' => 'DVD Drives',
                        'path' => 'storage-devices/optical-drives-burners/dvd-drives',
                    ],
                    [
                        'name' => 'Floppy Drives',
                        'path' => 'storage-devices/optical-drives-burners/floppy-drives',
                    ],
                    [
                        'name' => 'External CD DVD & Blu-ray Drives',
                        'path' => 'storage-devices/optical-drives-burners/external-cd-dvd-blu-ray-drives',
                    ],
                ],
            ],
        ],
    ],
    [
        'name' => 'Networking Devices',
        'path' => 'networking-devices',
        'children' => [
            [
                'name' => 'Network Products',
                'path' => 'networking-devices/network-products',
                'children' => [
                    [
                        'name' => 'Network Adapters',
                        'path' => 'networking-devices/network-products/network-adapters',
                    ],
                    [
                        'name' => 'WAN Adapters',
                        'path' => 'networking-devices/network-products/wan-adapters',
                    ],
                    [
                        'name' => 'Network Accessories',
                        'path' => 'networking-devices/network-products/network-accessories',
                    ],
                    [
                        'name' => 'Gateways',
                        'path' => 'networking-devices/network-products/gateways',
                    ],
                    [
                        'name' => 'Bridges',
                        'path' => 'networking-devices/network-products/bridges',
                    ],
                    [
                        'name' => 'Hubs',
                        'path' => 'networking-devices/network-products/hubs',
                    ],
                    [
                        'name' => 'Network Print Servers',
                        'path' => 'networking-devices/network-products/network-print-servers',
                    ],
                    [
                        'name' => 'Media Converters',
                        'path' => 'networking-devices/network-products/media-converters',
                    ],
                    [
                        'name' => 'Network & Accessories Miscellaneous',
                        'path' => 'networking-devices/network-products/network-accessories-miscellaneous',
                    ],
                ],
            ],
            [
                'name' => 'Network Modules',
                'path' => 'networking-devices/network-modules',
                'children' => [
                    [
                        'name' => 'LAN & WAN Modules',
                        'path' => 'networking-devices/network-modules/lan-wan-modules',
                    ],
                    [
                        'name' => 'Transceiver',
                        'path' => 'networking-devices/network-modules/transceiver',
                    ],
                    [
                        'name' => 'VPN Encrypt Module',
                        'path' => 'networking-devices/network-modules/vpn-encrypt-module',
                    ],
                ],
            ],
            [
                'name' => 'Switches',
                'path' => 'networking-devices/switches',
                'children' => [
                    [
                        'name' => 'Switch Modules',
                        'path' => 'networking-devices/switches/switch-modules',
                    ],
                    [
                        'name' => 'Network Switches',
                        'path' => 'networking-devices/switches/network-switches',
                    ],
                    [
                        'name' => 'KVM Switches',
                        'path' => 'networking-devices/switches/kvm-switches',
                    ],
                    [
                        'name' => 'Miscellaneous',
                        'path' => 'networking-devices/switches/miscellaneous',
                    ],
                ],
            ],
            [
                'name' => 'Telephony',
                'path' => 'networking-devices/telephony',
                'children' => [
                    [
                        'name' => 'IP Phones',
                        'path' => 'networking-devices/telephony/ip-phones',
                    ],
                    [
                        'name' => 'Phones Accessories',
                        'path' => 'networking-devices/telephony/phones-accessories',
                    ],
                    [
                        'name' => 'Audio & Video Conferencing',
                        'path' => 'networking-devices/telephony/audio-video-conferencing',
                    ],
                ],
            ],
            [
                'name' => 'Wireless Products',
                'path' => 'networking-devices/wireless-products',
                'children' => [
                    [
                        'name' => 'Wireless LAN Controllers',
                        'path' => 'networking-devices/wireless-products/wireless-lan-controllers',
                    ],
                    [
                        'name' => 'Wireless Access Points',
                        'path' => 'networking-devices/wireless-products/wireless-access-points',
                    ],
                    [
                        'name' => 'Wireless Router',
                        'path' => 'networking-devices/wireless-products/wireless-router',
                    ],
                    [
                        'name' => 'Wireless LAN Card',
                        'path' => 'networking-devices/wireless-products/wireless-lan-card',
                    ],
                    [
                        'name' => 'Wireless Accessories',
                        'path' => 'networking-devices/wireless-products/wireless-accessories',
                    ],
                ],
            ],
            [
                'name' => 'Modems',
                'path' => 'networking-devices/modems',
                'children' => [
                    [
                        'name' => 'Modem Miscellaneous',
                        'path' => 'networking-devices/modems/modem-miscellaneous',
                    ],
                    [
                        'name' => 'Modem Accessories',
                        'path' => 'networking-devices/modems/modem-accessories',
                    ],
                    [
                        'name' => 'USB Modem',
                        'path' => 'networking-devices/modems/usb-modem',
                    ],
                ],
            ],
            [
                'name' => 'Routers',
                'path' => 'networking-devices/routers',
                'children' => [
                    [
                        'name' => 'Wireless Routers',
                        'path' => 'networking-devices/routers/wireless-routers',
                    ],
                    [
                        'name' => 'Router Chassis & Modules',
                        'path' => 'networking-devices/routers/router-chassis-modules',
                    ],
                    [
                        'name' => 'Routers Memory & Modules',
                        'path' => 'networking-devices/routers/routers-memory-modules',
                    ],
                    [
                        'name' => 'Router Chassis',
                        'path' => 'networking-devices/routers/router-chassis',
                    ],
                ],
            ],
            [
                'name' => 'Network & Security Appliances',
                'path' => 'networking-devices/network-security-appliances',
                'children' => [
                    [
                        'name' => 'Firewalls',
                        'path' => 'networking-devices/network-security-appliances/firewalls',
                    ],
                    [
                        'name' => 'Load Balancers',
                        'path' => 'networking-devices/network-security-appliances/load-balancers',
                    ],
                    [
                        'name' => 'Network Management Devices',
                        'path' => 'networking-devices/network-security-appliances/network-management-devices',
                    ],
                    [
                        'name' => 'Network Monitoring',
                        'path' => 'networking-devices/network-security-appliances/network-monitoring',
                    ],
                ],
            ],
        ],
    ],
    [
        'name' => 'PC Servers & Software',
        'path' => 'pc-servers-software',
        'children' => [
            [
                'name' => 'Servers',
                'path' => 'pc-servers-software/servers',
                'children' => [
                    [
                        'name' => 'Server Systems',
                        'path' => 'pc-servers-software/servers/server-systems',
                    ],
                    [
                        'name' => 'Server Accessories',
                        'path' => 'pc-servers-software/servers/server-accessories',
                    ],
                    [
                        'name' => 'NAS Servers',
                        'path' => 'pc-servers-software/servers/nas-servers',
                    ],
                    [
                        'name' => 'Server Barebones',
                        'path' => 'pc-servers-software/servers/server-barebones',
                    ],
                    [
                        'name' => 'Server Chassis',
                        'path' => 'pc-servers-software/servers/server-chassis',
                    ],
                    [
                        'name' => 'Server Racks & Cabinets',
                        'path' => 'pc-servers-software/servers/server-racks-cabinets',
                    ],
                    [
                        'name' => 'Server Miscellaneous',
                        'path' => 'pc-servers-software/servers/server-miscellaneous',
                    ],
                ],
            ],
            [
                'name' => 'Workstations',
                'path' => 'pc-servers-software/workstations',
                'children' => [
                    [
                        'name' => 'Workstation Systems',
                        'path' => 'pc-servers-software/workstations/workstation-systems',
                    ],
                    [
                        'name' => 'Workstation Accessories',
                        'path' => 'pc-servers-software/workstations/workstation-accessories',
                    ],
                ],
            ],
            [
                'name' => 'Desktops',
                'path' => 'pc-servers-software/desktops',
                'children' => [
                    [
                        'name' => 'Desktop Systems Accessories',
                        'path' => 'pc-servers-software/desktops/desktop-systems-accessories',
                    ],
                    [
                        'name' => 'Desktop Systems',
                        'path' => 'pc-servers-software/desktops/desktop-systems',
                    ],
                    [
                        'name' => 'Desktop Barebone',
                        'path' => 'pc-servers-software/desktops/desktop-barebone',
                    ],
                    [
                        'name' => 'Desktop Miscellaneous',
                        'path' => 'pc-servers-software/desktops/desktop-miscellaneous',
                    ],
                ],
            ],
            [
                'name' => 'Software',
                'path' => 'pc-servers-software/software',
                'children' => [
                    [
                        'name' => 'Operating Systems',
                        'path' => 'pc-servers-software/software/operating-systems',
                    ],
                    [
                        'name' => 'Software Licenses',
                        'path' => 'pc-servers-software/software/software-licenses',
                    ],
                ],
            ],
            [
                'name' => 'Laptops',
                'path' => 'pc-servers-software/laptops',
                'children' => [
                    [
                        'name' => 'Docking Stations & Replicators',
                        'path' => 'pc-servers-software/laptops/docking-stations-replicators',
                    ],
                    [
                        'name' => 'Hinge',
                        'path' => 'pc-servers-software/laptops/hinge',
                    ],
                    [
                        'name' => 'Laptop Covers',
                        'path' => 'pc-servers-software/laptops/laptop-covers',
                    ],
                    [
                        'name' => 'Laptop Systems',
                        'path' => 'pc-servers-software/laptops/laptop-systems',
                    ],
                    [
                        'name' => 'Laptop Accessories',
                        'path' => 'pc-servers-software/laptops/laptop-accessories',
                    ],
                ],
            ],
        ],
    ],
    [
        'name' => 'Motherboards',
        'path' => 'motherboards',
        'children' => [
            [
                'name' => 'Motherboards Classification',
                'path' => 'motherboards/motherboards-classification',
                'children' => [
                    [
                        'name' => 'Server Motherboards',
                        'path' => 'motherboards/motherboards-classification/server-motherboards',
                    ],
                    [
                        'name' => 'Desktop Motherboards',
                        'path' => 'motherboards/motherboards-classification/desktop-motherboards',
                    ],
                    [
                        'name' => 'Laptop Motherboards',
                        'path' => 'motherboards/motherboards-classification/laptop-motherboards',
                    ],
                    [
                        'name' => 'Intel Motherboards',
                        'path' => 'motherboards/motherboards-classification/intel-motherboards',
                    ],
                    [
                        'name' => 'AMD Motherboards',
                        'path' => 'motherboards/motherboards-classification/amd-motherboards',
                    ],
                    [
                        'name' => 'Motherboard Accessories',
                        'path' => 'motherboards/motherboards-classification/motherboard-accessories',
                    ],
                    [
                        'name' => 'Motherboards Miscellaneous',
                        'path' => 'motherboards/motherboards-classification/motherboards-miscellaneous',
                    ],
                    [
                        'name' => 'Others',
                        'path' => 'motherboards/motherboards-classification/others',
                    ],
                ],
            ],
        ],
    ],
    [
        'name' => 'Printers & Scanners',
        'path' => 'printers-scanners',
        'children' => [
            [
                'name' => 'Printer Accessories',
                'path' => 'printers-scanners/printer-accessories',
                'children' => [
                    [
                        'name' => 'Others Printer Accessories',
                        'path' => 'printers-scanners/printer-accessories/others-printer-accessories',
                    ],
                    [
                        'name' => 'Formatter Board',
                        'path' => 'printers-scanners/printer-accessories/formatter-board',
                    ],
                    [
                        'name' => 'Fuser',
                        'path' => 'printers-scanners/printer-accessories/fuser',
                    ],
                    [
                        'name' => 'Maintenance Kits',
                        'path' => 'printers-scanners/printer-accessories/maintenance-kits',
                    ],
                    [
                        'name' => 'Rollers',
                        'path' => 'printers-scanners/printer-accessories/rollers',
                    ],
                    [
                        'name' => 'Paper Tray',
                        'path' => 'printers-scanners/printer-accessories/paper-tray',
                    ],
                    [
                        'name' => 'Duplexer',
                        'path' => 'printers-scanners/printer-accessories/duplexer',
                    ],
                    [
                        'name' => 'Automatic Document Feeder (ADF)',
                        'path' => 'printers-scanners/printer-accessories/automatic-document-feeder-adf',
                    ],
                    [
                        'name' => 'Miscellaneous',
                        'path' => 'printers-scanners/printer-accessories/miscellaneous',
                    ],
                ],
            ],
            [
                'name' => 'Printers',
                'path' => 'printers-scanners/printers',
                'children' => [
                    [
                        'name' => 'Laser Printers',
                        'path' => 'printers-scanners/printers/laser-printers',
                    ],
                    [
                        'name' => 'InkJet Printers',
                        'path' => 'printers-scanners/printers/inkjet-printers',
                    ],
                    [
                        'name' => 'Multifunction Printers',
                        'path' => 'printers-scanners/printers/multifunction-printers',
                    ],
                    [
                        'name' => 'Plotters',
                        'path' => 'printers-scanners/printers/plotters',
                    ],
                    [
                        'name' => 'All-in-One Printers',
                        'path' => 'printers-scanners/printers/all-in-one-printers',
                    ],
                    [
                        'name' => 'Receipt Printer',
                        'path' => 'printers-scanners/printers/receipt-printer',
                    ],
                    [
                        'name' => 'Dot Matrix Printers',
                        'path' => 'printers-scanners/printers/dot-matrix-printers',
                    ],
                ],
            ],
            [
                'name' => 'Scanner Faxes & Copiers',
                'path' => 'printers-scanners/scanner-faxes-copiers',
                'children' => [
                    [
                        'name' => 'Scanner Faxes & Copiers Miscellaneous',
                        'path' => 'printers-scanners/scanner-faxes-copiers/scanner-faxes-copiers-miscellaneous',
                    ],
                    [
                        'name' => 'Printer Scanner & Fax Accessories',
                        'path' => 'printers-scanners/scanner-faxes-copiers/printer-scanner-fax-accessories',
                    ],
                    [
                        'name' => 'Scanners',
                        'path' => 'printers-scanners/scanner-faxes-copiers/scanners',
                    ],
                ],
            ],
            [
                'name' => 'Print Consumables',
                'path' => 'printers-scanners/print-consumables',
                'children' => [
                    [
                        'name' => 'Toner Cartridges',
                        'path' => 'printers-scanners/print-consumables/toner-cartridges',
                    ],
                    [
                        'name' => 'Ink Cartridges',
                        'path' => 'printers-scanners/print-consumables/ink-cartridges',
                    ],
                    [
                        'name' => 'Printer Paper',
                        'path' => 'printers-scanners/print-consumables/printer-paper',
                    ],
                ],
            ],
            [
                'name' => 'Printers & Cartridges',
                'path' => 'printers-scanners/printers-cartridges',
                'children' => [
                    [
                        'name' => 'Toner Cartridges',
                        'path' => 'printers-scanners/printers-cartridges/toner-cartridges',
                    ],
                ],
            ],
        ],
    ],
    [
        'name' => 'CPUs',
        'path' => 'cpus',
        'children' => [
            [
                'name' => 'Processors',
                'path' => 'cpus/processors',
                'children' => [
                    [
                        'name' => 'Intel Processors',
                        'path' => 'cpus/processors/intel-processors',
                    ],
                    [
                        'name' => 'AMD Processors',
                        'path' => 'cpus/processors/amd-processors',
                    ],
                    [
                        'name' => 'Proprietary Processors',
                        'path' => 'cpus/processors/proprietary-processors',
                    ],
                ],
            ],
            [
                'name' => 'Board',
                'path' => 'cpus/board',
                'children' => [
                    [
                        'name' => 'Processors Boards',
                        'path' => 'cpus/board/processors-boards',
                    ],
                    [
                        'name' => 'VRM',
                        'path' => 'cpus/board/vrm',
                    ],
                ],
            ],
        ],
    ],
    [
        'name' => 'Power',
        'path' => 'power',
        'children' => [
            [
                'name' => 'Power Classification',
                'path' => 'power/power-classification',
                'children' => [
                    [
                        'name' => 'Power Supplies',
                        'path' => 'power/power-classification/power-supplies',
                    ],
                    [
                        'name' => 'UPS',
                        'path' => 'power/power-classification/ups',
                    ],
                    [
                        'name' => 'Power Distribution Unit (PDU)',
                        'path' => 'power/power-classification/power-distribution-unit-pdu',
                    ],
                    [
                        'name' => 'Battery Chargers',
                        'path' => 'power/power-classification/battery-chargers',
                    ],
                    [
                        'name' => 'Other',
                        'path' => 'power/power-classification/other',
                    ],
                    [
                        'name' => 'Power Miscellaneous',
                        'path' => 'power/power-classification/power-miscellaneous',
                    ],
                    [
                        'name' => 'Power Inverters',
                        'path' => 'power/power-classification/power-inverters',
                    ],
                    [
                        'name' => 'Power Banks',
                        'path' => 'power/power-classification/power-banks',
                    ],
                    [
                        'name' => 'Power Distribution Unit',
                        'path' => 'power/power-classification/power-distribution-unit',
                    ],
                ],
            ],
        ],
    ],
    [
        'name' => 'Accessories & Batteries',
        'path' => 'accessories-batteries',
        'children' => [
            [
                'name' => 'Computer Accessories',
                'path' => 'accessories-batteries/computer-accessories',
                'children' => [
                    [
                        'name' => 'Card Readers',
                        'path' => 'accessories-batteries/computer-accessories/card-readers',
                    ],
                    [
                        'name' => 'External Enclosures',
                        'path' => 'accessories-batteries/computer-accessories/external-enclosures',
                    ],
                    [
                        'name' => 'Add-On Cards',
                        'path' => 'accessories-batteries/computer-accessories/add-on-cards',
                    ],
                    [
                        'name' => 'Controller Panels',
                        'path' => 'accessories-batteries/computer-accessories/controller-panels',
                    ],
                    [
                        'name' => 'Mouse Pad',
                        'path' => 'accessories-batteries/computer-accessories/mouse-pad',
                    ],
                ],
            ],
            [
                'name' => 'Input Devices',
                'path' => 'accessories-batteries/input-devices',
                'children' => [
                    [
                        'name' => 'Mouse',
                        'path' => 'accessories-batteries/input-devices/mouse',
                    ],
                    [
                        'name' => 'Misc Input Devices',
                        'path' => 'accessories-batteries/input-devices/misc-input-devices',
                    ],
                ],
            ],
            [
                'name' => 'Cooling Fans & Heat Sink',
                'path' => 'accessories-batteries/cooling-fans-heat-sink',
                'children' => [
                    [
                        'name' => 'Cooling Fans',
                        'path' => 'accessories-batteries/cooling-fans-heat-sink/cooling-fans',
                    ],
                    [
                        'name' => 'Fans & Heatsinks Combo',
                        'path' => 'accessories-batteries/cooling-fans-heat-sink/fans-heatsinks-combo',
                    ],
                    [
                        'name' => 'Heatsink',
                        'path' => 'accessories-batteries/cooling-fans-heat-sink/heatsink',
                    ],
                    [
                        'name' => 'Cooling Fans & Heatsinks Miscellaneous',
                        'path' => 'accessories-batteries/cooling-fans-heat-sink/cooling-fans-heatsinks-miscellaneous',
                    ],
                ],
            ],
            [
                'name' => 'Keyboards',
                'path' => 'accessories-batteries/keyboards',
                'children' => [
                    [
                        'name' => 'Laptop Keyboard',
                        'path' => 'accessories-batteries/keyboards/laptop-keyboard',
                    ],
                    [
                        'name' => 'Desktop Keyboard',
                        'path' => 'accessories-batteries/keyboards/desktop-keyboard',
                    ],
                    [
                        'name' => 'Wireless Keyboard',
                        'path' => 'accessories-batteries/keyboards/wireless-keyboard',
                    ],
                ],
            ],
            [
                'name' => 'Batteries',
                'path' => 'accessories-batteries/batteries',
                'children' => [
                    [
                        'name' => 'UPS Battery',
                        'path' => 'accessories-batteries/batteries/ups-battery',
                    ],
                    [
                        'name' => 'Laptop Battery',
                        'path' => 'accessories-batteries/batteries/laptop-battery',
                    ],
                ],
            ],
        ],
    ],
    [
        'name' => 'Cables & Adapters',
        'path' => 'cables-adapters',
        'children' => [
            [
                'name' => 'Cables',
                'path' => 'cables-adapters/cables',
                'children' => [
                    [
                        'name' => 'Network Ethernet Cables',
                        'path' => 'cables-adapters/cables/network-ethernet-cables',
                    ],
                    [
                        'name' => 'Miscellaneous Cables',
                        'path' => 'cables-adapters/cables/miscellaneous-cables',
                    ],
                    [
                        'name' => 'Cable Management Arm',
                        'path' => 'cables-adapters/cables/cable-management-arm',
                    ],
                    [
                        'name' => 'Fiber Optic Cables',
                        'path' => 'cables-adapters/cables/fiber-optic-cables',
                    ],
                    [
                        'name' => 'Phone Cables',
                        'path' => 'cables-adapters/cables/phone-cables',
                    ],
                    [
                        'name' => 'Power Cables',
                        'path' => 'cables-adapters/cables/power-cables',
                    ],
                    [
                        'name' => 'USB Cables',
                        'path' => 'cables-adapters/cables/usb-cables',
                    ],
                    [
                        'name' => 'KVM Cables',
                        'path' => 'cables-adapters/cables/kvm-cables',
                    ],
                    [
                        'name' => 'Data Cables',
                        'path' => 'cables-adapters/cables/data-cables',
                    ],
                    [
                        'name' => 'Video Cables',
                        'path' => 'cables-adapters/cables/video-cables',
                    ],
                    [
                        'name' => 'SCSI Cables',
                        'path' => 'cables-adapters/cables/scsi-cables',
                    ],
                    [
                        'name' => 'SAS Cables',
                        'path' => 'cables-adapters/cables/sas-cables',
                    ],
                    [
                        'name' => 'SATA Cables',
                        'path' => 'cables-adapters/cables/sata-cables',
                    ],
                ],
            ],
            [
                'name' => 'Adapters',
                'path' => 'cables-adapters/adapters',
                'children' => [
                    [
                        'name' => 'Power Adapter',
                        'path' => 'cables-adapters/adapters/power-adapter',
                    ],
                    [
                        'name' => 'Connectors',
                        'path' => 'cables-adapters/adapters/connectors',
                    ],
                    [
                        'name' => 'Interposer',
                        'path' => 'cables-adapters/adapters/interposer',
                    ],
                    [
                        'name' => 'USB Converters',
                        'path' => 'cables-adapters/adapters/usb-converters',
                    ],
                ],
            ],
            [
                'name' => 'Video Cables',
                'path' => 'cables-adapters/video-cables',
            ],
        ],
    ],
    [
        'name' => 'Audio and Video',
        'path' => 'audio-and-video',
        'children' => [
            [
                'name' => 'Videos & Graphics',
                'path' => 'audio-and-video/videos-graphics',
                'children' => [
                    [
                        'name' => 'Video Cards',
                        'path' => 'audio-and-video/videos-graphics/video-cards',
                    ],
                    [
                        'name' => 'Others',
                        'path' => 'audio-and-video/videos-graphics/others',
                    ],
                    [
                        'name' => 'Video Devices & TV Tuners',
                        'path' => 'audio-and-video/videos-graphics/video-devices-tv-tuners',
                    ],
                    [
                        'name' => 'USB Display Adapters',
                        'path' => 'audio-and-video/videos-graphics/usb-display-adapters',
                    ],
                    [
                        'name' => 'Video & Graphics Miscellaneous',
                        'path' => 'audio-and-video/videos-graphics/video-graphics-miscellaneous',
                    ],
                    [
                        'name' => 'Video Card Accessories',
                        'path' => 'audio-and-video/videos-graphics/video-card-accessories',
                    ],
                ],
            ],
            [
                'name' => 'Monitors',
                'path' => 'audio-and-video/monitors',
                'children' => [
                    [
                        'name' => 'LCD Monitor',
                        'path' => 'audio-and-video/monitors/lcd-monitor',
                    ],
                    [
                        'name' => 'Laptop LCD & LED Screen',
                        'path' => 'audio-and-video/monitors/laptop-lcd-led-screen',
                    ],
                    [
                        'name' => 'LED Monitor',
                        'path' => 'audio-and-video/monitors/led-monitor',
                    ],
                    [
                        'name' => 'Monitor Accessories',
                        'path' => 'audio-and-video/monitors/monitor-accessories',
                    ],
                    [
                        'name' => 'Touch Screen LCD & LED',
                        'path' => 'audio-and-video/monitors/touch-screen-lcd-led',
                    ],
                    [
                        'name' => 'KVM LCD & Keyboard Combo',
                        'path' => 'audio-and-video/monitors/kvm-lcd-keyboard-combo',
                    ],
                ],
            ],
            [
                'name' => 'Sound Cards & MIDI Devices',
                'path' => 'audio-and-video/sound-cards-midi-devices',
                'children' => [
                    [
                        'name' => 'Sound Cards',
                        'path' => 'audio-and-video/sound-cards-midi-devices/sound-cards',
                    ],
                    [
                        'name' => 'Sound Cards Accessories',
                        'path' => 'audio-and-video/sound-cards-midi-devices/sound-cards-accessories',
                    ],
                ],
            ],
            [
                'name' => 'Camera',
                'path' => 'audio-and-video/camera',
                'children' => [
                    [
                        'name' => 'Web Cams',
                        'path' => 'audio-and-video/camera/web-cams',
                    ],
                ],
            ],
            [
                'name' => 'Projectors',
                'path' => 'audio-and-video/projectors',
                'children' => [
                    [
                        'name' => 'Projector',
                        'path' => 'audio-and-video/projectors/projectors',
                    ],
                ],
            ],
        ],
    ],
    [
        'name' => 'Featured',
        'path' => 'featured',
    ],
    [
        'name' => 'Promotional Products',
        'path' => 'promotional-products',
        'children' => [
            [
                'name' => 'Promotion HP Products',
                'path' => 'promotional-products/promotion-hp-products',
            ],
            [
                'name' => 'Promotion Cisco Products',
                'path' => 'promotional-products/promotion-cisco-products',
            ],
            [
                'name' => 'Promotional Western Digital Products',
                'path' => 'promotional-products/promotional-juniper-products',
            ],
            [
                'name' => 'Promotional Seagate Products',
                'path' => 'promotional-products/promotional-seagate-products',
            ],
            [
                'name' => 'Promotional Dell Products',
                'path' => 'promotional-products/promotional-dell-products',
            ],
        ],
    ],
];
}

function bdus_category_column_class(array $children): string
{
    $count = count($children);
    if ($count <= 1) {
        return 'columns1';
    }
    if ($count === 2) {
        return 'columns2';
    }
    return 'columns3';
}

function bdus_category_menu_list(): array
{
    $list = [];
    foreach (bdus_static_category_menu() as $item) {
        $list[] = [
            'navIndex' => count($list),
            'item' => $item,
            'children' => $item['children'] ?? [],
        ];
    }
    return $list;
}

function bdus_first_category_with_children_index(): int
{
    foreach (bdus_category_menu_list() as $entry) {
        if (!empty($entry['children'])) {
            return (int) $entry['navIndex'];
        }
    }
    return 0;
}
