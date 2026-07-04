<?php
/**
 * BSHS Computing — Networking Question Bank
 * NEVER include this file in anything sent to the browser directly.
 * 'correct' is a 0-based index into 'options'.
 */

function get_question_bank(): array {
    return [
        ['id'=>1,'q'=>"Which of the following BEST defines a computer network?",
         'options'=>["A single computer connected to a monitor and keyboard","Two or more computers or computing devices connected to share resources and data","A set of rules governing how computers communicate","The physical layout of cables in an office building"],'correct'=>1],

        ['id'=>2,'q'=>"A Network Interface Card (NIC) is primarily responsible for which function?",
         'options'=>["Routing data packets between networks","Storing data permanently on the computer","Converting data from a device into a format suitable for network transmission","Filtering unauthorised network traffic"],'correct'=>2],

        ['id'=>3,'q'=>"Which network device relays a received signal with amplification to ALL connected devices without filtering?",
         'options'=>["Router","Switch","Hub","Modem"],'correct'=>2],

        ['id'=>4,'q'=>"A MAC address is a ________-bit number used to identify devices in a network.",
         'options'=>["16","32","48","64"],'correct'=>2],

        ['id'=>5,'q'=>"Which layer of the OSI model handles the physical transmission of raw bits over a medium such as copper wire or fibre optic cable?",
         'options'=>["Data Link Layer","Network Layer","Transport Layer","Physical Layer"],'correct'=>3],

        ['id'=>6,'q'=>"The OSI model consists of how many layers?",
         'options'=>["4","5","6","7"],'correct'=>3],

        ['id'=>7,'q'=>"Which protocol is responsible for addressing and routing data packets across different networks in the OSI model?",
         'options'=>["TCP","IP","HTTP","DNS"],'correct'=>1],

        ['id'=>8,'q'=>"In a Peer-to-Peer (P2P) network, which of the following is TRUE?",
         'options'=>["There is always a central server managing all resources","All devices act as both clients and servers","The network is more secure than client-server models","It is ideal for networks with more than 50 computers"],'correct'=>1],

        ['id'=>9,'q'=>"Which of the following is NOT a component of a computer network?",
         'options'=>["Network Interface Card (NIC)","Router","Spreadsheet software","Wireless Access Point (WAP)"],'correct'=>2],

        ['id'=>10,'q'=>"What does the acronym DNS stand for in computer networking?",
         'options'=>["Data Network System","Domain Name System","Dynamic Node Service","Digital Network Standard"],'correct'=>1],

        ['id'=>11,'q'=>"Which type of network topology connects all devices in a closed loop where each device is connected to exactly two others?",
         'options'=>["Star Topology","Bus Topology","Ring Topology","Mesh Topology"],'correct'=>2],

        ['id'=>12,'q'=>"A firewall in a computer network serves primarily to:",
         'options'=>["Boost internet speed for all connected devices","Monitor and control incoming and outgoing network traffic to prevent unauthorised access","Convert digital signals to analogue signals for transmission","Assign IP addresses to devices on the network"],'correct'=>1],

        ['id'=>13,'q'=>"Which type of area network is designed for short-range personal communication, typically less than 10 metres?",
         'options'=>["WAN","MAN","LAN","PAN"],'correct'=>3],

        ['id'=>14,'q'=>"The Cloud in computing refers to:",
         'options'=>["Physical servers located in your school's computer lab","Servers accessed over the internet and the software and databases running on them","A type of wireless network protocol","An offline data backup solution"],'correct'=>1],

        ['id'=>15,'q'=>"Which of these wireless technologies requires devices to be within 4 centimetres of each other for communication?",
         'options'=>["Bluetooth","Wi-Fi","Near Field Communication (NFC)","Infrared (IR)"],'correct'=>2],

        ['id'=>16,'q'=>"Adwoa works in a school computer lab with 30 computers, a printer, and a shared internet connection. This is BEST described as which type of network?",
         'options'=>["PAN (Personal Area Network)","MAN (Metropolitan Area Network)","LAN (Local Area Network)","WAN (Wide Area Network)"],'correct'=>2],

        ['id'=>17,'q'=>"Kofi wants to connect his wireless mouse to his laptop computer. Which wireless technology is MOST appropriate?",
         'options'=>["Wi-Fi","Satellite","Bluetooth","Cellular Communication"],'correct'=>2],

        ['id'=>18,'q'=>"A student in Kumasi needs to access her school's network resources while working from home. Which tool would allow her to do this SECURELY?",
         'options'=>["A firewall","A VPN (Virtual Private Network)","A hub","An NFC tag"],'correct'=>1],

        ['id'=>19,'q'=>"Ama is setting up a network for 8 computers in her family business in Accra. She wants a simple, low-cost setup. Which network architecture is MOST suitable?",
         'options'=>["Client-Server Architecture","Peer-to-Peer Architecture","Cloud Network Architecture","Metropolitan Area Network Architecture"],'correct'=>1],

        ['id'=>20,'q'=>"A GCB Bank branch in Tamale needs to connect to the bank's head office in Accra to process transactions. Which type of network BEST describes this connection?",
         'options'=>["PAN","LAN","MAN","WAN"],'correct'=>3],

        ['id'=>21,'q'=>"Yaw installs an Ethernet cable in his school lab and connects it to a central device. Individual device failures do not affect others on the network. Which topology is used?",
         'options'=>["Bus Topology","Ring Topology","Star Topology","Mesh Topology"],'correct'=>2],

        ['id'=>22,'q'=>"A network engineer chooses Fibre Optic cable for a data centre backbone. Which characteristic of fibre optic BEST justifies this choice?",
         'options'=>["Very low cost and easy installation","Very high bandwidth and immunity to electromagnetic interference","Short repeater spacing of 2–10 km","Susceptibility to external interference"],'correct'=>1],

        ['id'=>23,'q'=>"During school registration at Prempeh College, students tap their ID cards on a reader to pay fees. Which technology enables this payment?",
         'options'=>["Bluetooth","Infrared (IR)","Near Field Communication (NFC)","Wi-Fi"],'correct'=>2],

        ['id'=>24,'q'=>"A school network administrator needs to manage security configurations, software updates, and user permissions from one location. Which advantage of networking does this represent?",
         'options'=>["Resource Sharing","Centralised Management","Global Connectivity","Improved Scalability"],'correct'=>1],

        ['id'=>25,'q'=>"Which layer of the OSI model provides network services directly to the user, such as email, file transfer, and web browsing?",
         'options'=>["Presentation Layer (Layer 6)","Session Layer (Layer 5)","Application Layer (Layer 7)","Transport Layer (Layer 4)"],'correct'=>2],

        ['id'=>26,'q'=>"A University of Ghana lecturer in Legon is teaching students in Navrongo via video call. This uses which type of network?",
         'options'=>["PAN","LAN","MAN","WAN"],'correct'=>3],

        ['id'=>27,'q'=>"In a client-server network used by a Ghanaian hospital, which device typically stores all patient records?",
         'options'=>["Hub","Server","Modem","Wireless access point"],'correct'=>1],

        ['id'=>28,'q'=>"An SHS student is using the school's Wi-Fi to submit an assignment. At which OSI layer does Wi-Fi primarily operate physically?",
         'options'=>["Layer 3 – Network Layer","Layer 4 – Transport Layer","Layer 1 – Physical Layer","Layer 7 – Application Layer"],'correct'=>2],

        ['id'=>29,'q'=>"Kwame's business has offices on three floors of the same building in Accra. Which cable type is MOST commonly used to connect workstations within this LAN?",
         'options'=>["Coaxial cable","Fibre optic cable","Satellite link","Unshielded Twisted Pair (UTP) cable"],'correct'=>3],

        ['id'=>30,'q'=>"A school with 40 workstations needs the ability to easily add more computers in the future. Which topology BEST supports this scalability?",
         'options'=>["Bus Topology","Ring Topology","Star Topology","Mesh Topology"],'correct'=>2],

        ['id'=>31,'q'=>"Efua is the ICT coordinator at Bisease Senior High School. The school has 5 departments, each with 2 stand-alone computers. The headmaster wants all computers connected so the bursar can print from any department. Which type of network should Efua recommend?",
         'options'=>["HPAN","LAN","MAN","WAN"],'correct'=>1],

        ['id'=>32,'q'=>"To allow multiple departments to share one printer, which advantage of networking is the school MOST benefiting from?",
         'options'=>["Global Connectivity","Remote Access","Resource Sharing","Real-Time Data Exchange"],'correct'=>2],

        ['id'=>33,'q'=>"Efua recommends a network architecture where student records are stored on a powerful central machine managed by the school. Which architecture is this?",
         'options'=>["Peer-to-Peer Architecture","Client-Server Architecture","Bus Topology Architecture","Cloud-Only Architecture"],'correct'=>1],

        ['id'=>34,'q'=>"Kwabena, a network engineer, is setting up a bank in Sunyani with 30 workstations. The bank requires that a single cable failure should NOT bring down the entire network. Which topology does this requirement rule out?",
         'options'=>["Star Topology","Mesh Topology","Bus Topology","Tree Topology"],'correct'=>2],

        ['id'=>35,'q'=>"For the bank to have maximum redundancy, with every workstation connected to every other workstation, which topology should Kwabena choose?",
         'options'=>["Star Topology","Ring Topology","Bus Topology","Mesh Topology"],'correct'=>3],

        ['id'=>36,'q'=>"Kwabena uses a switch rather than a hub for the bank's network. What is the KEY advantage of using a switch?",
         'options'=>["A switch amplifies signals to all ports simultaneously","A switch uses MAC addresses to send data only to the intended recipient","A switch converts analogue signals to digital signals","A switch is cheaper than a hub"],'correct'=>1],

        ['id'=>37,'q'=>"Abena, a data manager at Komfo Anokye Teaching Hospital (KATH), wants to migrate patient records from a local server to a cloud network. Which is a PRIMARY advantage of the cloud over the hospital's existing local server?",
         'options'=>["Cloud networks eliminate the need for internet connectivity","Cloud networks are always less expensive regardless of usage","Cloud networks allow on-demand scalability and remote access from anywhere","Cloud networks do not require any security measures"],'correct'=>2],

        ['id'=>38,'q'=>"A cloud network uses a client-server model where the cloud acts as the server. In this model, which devices at KATH act as CLIENTS?",
         'options'=>["The ISP servers in Accra","Doctors' and nurses' computers, smartphones, and tablets","The fibre optic cables in the hospital","The wireless access points on the hospital walls"],'correct'=>1],

        ['id'=>39,'q'=>"What is one SECURITY RISK Abena must consider before migrating to a cloud network?",
         'options'=>["The hospital will lose all patient data permanently","Patient data stored in the cloud could be targeted by hackers if security measures are weak","Cloud networks do not allow data to be backed up","Only one user can access the cloud at a time"],'correct'=>1],

        ['id'=>40,'q'=>"Esi lives in a remote village in the Upper East Region with no phone signal or cables. Which wireless technology does Starlink use to provide her internet access?",
         'options'=>["Bluetooth","NFC","Satellite Communication","Infrared"],'correct'=>2],

        ['id'=>41,'q'=>"Esi's friend Akos nearby can access the internet through a mobile phone network. Which wireless communication technology enables Akos's connection?",
         'options'=>["Wi-Fi","Cellular Communication (Mobile Network)","Bluetooth","Power Line Communication"],'correct'=>1],

        ['id'=>42,'q'=>"Esi's school gets Starlink. How does this improve the school's access to education resources?",
         'options'=>["It limits teachers from sharing materials","It provides fast internet access where phone signals are unavailable, enabling online research and resources","It replaces all need for textbooks and teachers","It connects only to local Ghanaian websites"],'correct'=>1],

        ['id'=>43,'q'=>"DM Technologies is installing a network for a new office block in Kete-Krachi across 3 floors. For the inter-floor backbone connection requiring high-speed, long-distance, interference-free data transfer, which cable is MOST appropriate?",
         'options'=>["Coaxial cable","Unshielded Twisted Pair (UTP) Cat5e","Fibre Optic cable","Power Line Communication cables"],'correct'=>2],

        ['id'=>44,'q'=>"DM Technologies connects each floor's workstations to floor switches, which then connect to a central core switch. This hierarchical structure is an example of which topology?",
         'options'=>["Ring Topology","Bus Topology","Tree (Hierarchical) Topology","Mesh Topology"],'correct'=>2],

        ['id'=>45,'q'=>"To future-proof the network so workstations can be added without major changes, which architecture should DM Technologies recommend?",
         'options'=>["Bus Topology with coaxial cable","Ring Topology with no central switch","Star Topology with a central manageable switch","Peer-to-Peer with no server"],'correct'=>2],

        ['id'=>46,'q'=>"EVALUATE: A school IT committee is deciding between a P2P and a client-server network. Which factor would make the client-server model the BETTER CHOICE?",
         'options'=>["The school has only 5 computers and a very limited budget","The school needs centralised management of 200 student records with secure access controls","Students need to share files informally between pairs of computers only","The school wants to avoid buying a dedicated server computer"],'correct'=>1],

        ['id'=>47,'q'=>"ANALYSE: In the OSI model, which mnemonic correctly represents the layers from the APPLICATION layer (Layer 7) down to the PHYSICAL layer (Layer 1)?",
         'options'=>["Please Do Not Throw Sausage Pizza Away","A Penguin Said That Nobody Drinks Pepsi","All People Seem To Need Data Processing","Physically Dead Networks Transmit Security Protocol Applications"],'correct'=>1],

        ['id'=>48,'q'=>"JUSTIFY: A network administrator notices that adding more devices to a Bus Topology significantly slows down the network. What is the TECHNICAL reason for this?",
         'options'=>["A bus topology uses fibre optic cable that degrades with more connections","More devices on the shared bus cable increase the chances of data collisions, degrading performance","The central hub cannot handle more than 10 devices before failing","Bus topology requires each device to have its own IP address, running out quickly"],'correct'=>1],

        ['id'=>49,'q'=>"PREDICT: If the central switch in a Star Topology network at GCB Bank suddenly fails, what will happen to the network?",
         'options'=>["Only the device nearest to the switch will be affected","Nothing will happen; star topology is immune to central switch failures","The entire network will go down because all devices connect through the central switch","Data will automatically re-route through the failed switch to keep the network running"],'correct'=>2],
    ];
}
