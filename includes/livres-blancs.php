<?php
/**
 * Données des livres blancs sectoriels : cartes de /livre-blanc/, pages
 * /livre-blanc/<cle>/ (includes/livre-blanc-guide.php) et encarts de renvoi.
 * La clé doit correspondre à GUIDES dans netlify/functions/send-livre-blanc.mjs.
 * Contenu en français uniquement ; les faits viennent des PDF.
 */
if (!function_exists('sk_livres_blancs')) {

function sk_livres_blancs(): array {
    return [
  'entreprises' => [
    'sector' => 'Entreprises', 'pages' => 16,
    'title' => 'Bornes de recharge en entreprise : le guide complet 2026',
    'hook'  => 'Tout ce que votre entreprise doit savoir avant de déployer des bornes de recharge.',
    'points' => ['Réglementation LOM, Décret Tertiaire et quotas de parking', 'Load balancing, OCPP et interopérabilité GIREVE', 'Fiscalité, remboursement URSSAF et financement'],
    'seo_title' => 'Borne de recharge en entreprise : guide 2026 (PDF gratuit)',
    'seo_desc'  => 'LOM, Décret Tertiaire, pilotage de la puissance, fiscalité : le livre blanc gratuit pour installer des bornes de recharge dans votre entreprise.',
    'h1' => 'Bornes de recharge en entreprise : le guide 2026',
    'intro' => [
      'Installer des bornes de recharge au travail touche à la fois la conformité du parking, la facture d’électricité, la politique de mobilité des salariés et la fiscalité. Ce livre blanc s’adresse aux directions générales, financières, RH et informatiques qui doivent décider sans se tromper de dimensionnement.',
    ],
    'sections' => [
      ['Ce que la réglementation demande à votre parking', 'La loi d’orientation des mobilités (LOM) encadre l’équipement des parkings des bâtiments non résidentiels. Depuis le 1er janvier 2025, les parkings existants de plus de 20 places doivent disposer d’au moins un point de recharge par tranche de 20 places, dont un accessible aux personnes à mobilité réduite. Les bâtiments neufs ou lourdement rénovés ont des obligations de pré-équipement. Certaines PME propriétaires et occupantes de leurs locaux sont exemptées : vérifiez votre situation avec votre conseil. Le Décret Tertiaire ajoute un enjeu de consommation pour les bâtiments de plus de 1 000 m².'],
      ['Éviter l’explosion de la puissance souscrite', 'C’est le point le plus souvent oublié. Plusieurs véhicules branchés en même temps peuvent faire grimper l’appel de puissance et le coût de l’abonnement. L’équilibrage dynamique de charge mesure la consommation du bâtiment, calcule la puissance disponible et la répartit entre les bornes selon des priorités : véhicules de flotte, collaborateurs, visiteurs.'],
      ['Choisir une installation qui reste évolutive', 'Le protocole ouvert OCPP permet de faire communiquer bornes et logiciels de fournisseurs différents, et évite de dépendre d’une solution propriétaire. L’itinérance via GIREVE intéresse les flottes multi-sites et les collaborateurs en déplacement. Le guide aborde aussi la facturation, le remboursement des recharges et le traitement URSSAF.'],
    ],
    'faq' => [
      ['Mon entreprise est-elle obligée d’installer des bornes ?', 'Cela dépend de la taille du parking, de l’ancienneté du bâtiment et du statut de l’occupant. Un parking de plus de 20 places d’un bâtiment non résidentiel est en principe concerné, sauf exemption.'],
      ['Faut-il augmenter l’abonnement électrique ?', 'Pas systématiquement. Un pilotage de la puissance permet souvent d’installer plusieurs bornes sur le raccordement existant ; une étude technique le confirme.'],
    ],
  ],
  'restaurants' => [
    'sector' => 'Restaurants', 'pages' => 17,
    'title' => 'Le guide pour installer des bornes de recharge dans votre restaurant',
    'hook'  => 'Un repas dure 45 min à 2 h : exactement le temps d’une recharge.',
    'points' => ['Recharge en temps masqué : attirer et fidéliser', 'Obligations LOM et calendrier', 'Modèles économiques et financement'],
    'seo_title' => 'Borne de recharge pour restaurant : guide 2026 (PDF gratuit)',
    'seo_desc'  => 'Quelle puissance, quelles obligations, quel modèle économique ? Le livre blanc gratuit pour installer une borne de recharge dans votre restaurant.',
    'h1' => 'Borne de recharge pour restaurant : le guide 2026',
    'intro' => [
      'Un repas dure entre 45 minutes et deux heures : c’est une fenêtre idéale pour recharger un véhicule électrique sans faire perdre une minute à votre client. On parle de recharge à destination. Ce livre blanc vous aide à dimensionner la bonne solution, sans surcapacité inutile.',
    ],
    'sections' => [
      ['Un argument pour attirer et fidéliser', 'Les conducteurs électriques préparent leurs arrêts avec des cartes et des applications comme ChargeMap, où l’on peut chercher par type de lieu. Peu de restaurants proposent la recharge, et moins encore la mettent en avant. La recharge peut être facturée, offerte aux clients de la salle, ou servir à votre personnel pendant son service.'],
      ['Partir de la durée du repas, pas de la puissance maximale', 'Spark 1 et Spark Plus délivrent 3,7 kW : pendant un repas d’1 h 30, un client récupère environ 5,5 kWh, soit une trentaine de kilomètres. Pour une recharge plus rapide, Spark powered by go-e va de 7,4 à 22 kW, dans la limite de ce que le véhicule accepte. La recharge rapide en courant continu est généralement excessive pour le temps d’un repas.'],
      ['Ce que dit la loi', 'Depuis le 1er janvier 2025, un bâtiment non résidentiel existant dont le parking compte plus de 20 places doit disposer d’au moins un point de recharge accessible PMR, puis d’un point par tranche de 20 places. Beaucoup de restaurants ont un parking plus petit et ne sont pas concernés. Une exemption existe pour les PME propriétaires et occupantes. Au-delà de 3,7 kW, l’installation est confiée à un professionnel qualifié IRVE.'],
      ['Protéger la cuisine', 'Les pics de consommation de la cuisine coïncident avec ceux de vos clients. Un module de gestion de l’énergie ajuste la puissance des bornes pour éviter un dépassement au moment du coup de feu.'],
    ],
    'faq' => [
      ['Puis-je réserver les bornes à mes clients ?', 'Oui. La loi compte des points de recharge et n’oblige pas à ouvrir les bornes aux non-clients.'],
      ['Combien d’autonomie un client récupère-t-il ?', 'À titre d’ordre de grandeur, environ 30 km en 1 h 30 à 3,7 kW, pour une consommation de 17 kWh aux 100 km.'],
    ],
  ],
  'hotels' => [
    'sector' => 'Hôtels', 'pages' => 16,
    'title' => 'Le guide pour installer des bornes de recharge dans votre hôtel',
    'hook'  => 'Sur Booking, le filtre « borne de recharge » écarte déjà les hôtels non équipés.',
    'points' => ['Apparaître là où le voyageur électrique cherche', 'Supervision, facturation et maintenance', 'Modèles économiques et financement'],
    'seo_title' => 'Borne de recharge pour hôtel : guide 2026 (PDF gratuit)',
    'seo_desc'  => 'Visibilité sur les plateformes, obligations LOM, puissance, facturation : le livre blanc gratuit pour installer des bornes de recharge dans votre hôtel.',
    'h1' => 'Borne de recharge pour hôtel : le guide 2026',
    'intro' => [
      'Avant de comparer les prix, le voyageur électrique se demande où il va recharger cette nuit. Les plateformes de réservation proposent un filtre « borne de recharge » : un établissement non équipé sort des résultats de cette clientèle. Ce livre blanc distingue ce qui est obligatoire de ce qui est stratégique.',
    ],
    'sections' => [
      ['Pourquoi s’équiper maintenant', 'La recharge sur place permet d’arriver, brancher et repartir le lendemain avec une batterie pleine. Les grandes chaînes ont annoncé des programmes d’équipement ; pour un hôtel indépendant, l’enjeu est de ne pas leur laisser cet avantage. La borne sert aussi aux voyageurs d’affaires, aux séminaires et aux clients du restaurant, et appuie votre démarche environnementale.'],
      ['Deux usages, deux puissances', 'Le client qui dort chez vous laisse sa voiture 10 à 14 heures : à 3,7 kW (Spark 1, Spark Plus), il récupère environ 37 à 52 kWh, soit de l’ordre de 200 à 300 km. Le client de passage, présent 2 à 4 heures pour un déjeuner ou une réunion, profite davantage d’une borne plus puissante, comme Spark powered by go-e (7,4 à 22 kW), si son véhicule l’accepte.'],
      ['Ce que dit la loi', 'Depuis le 1er janvier 2025, un hôtel existant dont le parking compte plus de 20 places doit disposer d’au moins un point de recharge sur une place PMR, puis d’un point par tranche de 20 places. Un hôtel possédé et occupé par une PME est exempté. Un hôtel neuf ou fortement rénové doit prévoir le pré-équipement dès 10 places.'],
      ['Facturer et piloter', 'La recharge peut être incluse, offerte ou facturée au kWh. Un pilotage de l’énergie fait charger les véhicules quand l’hôtel consomme peu, notamment la nuit, sans dépasser la puissance souscrite.'],
    ],
    'faq' => [
      ['Comment le client branche-t-il son véhicule ?', 'Spark 1 est équipée d’une prise de type E/F : le client utilise son câble de recharge sur prise domestique. Spark powered by go-e dispose d’un câble Type 2.'],
      ['Faut-il ouvrir les bornes au public ?', 'Non. Si vous le faites, des règles s’appliquent : paiement par carte sans abonnement, prix affiché et interopérabilité.'],
    ],
  ],
  'gites' => [
    'sector' => 'Gîtes & locations saisonnières', 'pages' => 16,
    'title' => 'Le guide pour installer une borne de recharge dans votre gîte ou location saisonnière',
    'hook'  => 'Airbnb et Booking proposent un filtre « borne de recharge » : soyez dans les résultats.',
    'points' => ['Gagner en visibilité sur Airbnb et Booking', 'Quelle borne choisir, à quel coût', 'Financer et rentabiliser son projet'],
    'seo_title' => 'Borne de recharge pour gîte et Airbnb : guide 2026 (PDF gratuit)',
    'seo_desc'  => 'Airbnb, Booking, puissance, refacturation, assurance : le livre blanc gratuit pour installer une borne de recharge dans un gîte ou une location saisonnière.',
    'h1' => 'Borne de recharge pour gîte et location saisonnière : le guide 2026',
    'intro' => [
      'Le premier réflexe d’un voyageur électrique qui réserve un gîte, une maison d’hôtes ou un appartement est de se demander où il va recharger. Avec une à quelques places de stationnement, l’installation reste simple : l’enjeu n’est pas la puissance, mais le choix de la solution, la gestion des accès et la facturation.',
    ],
    'sections' => [
      ['Ce que la borne apporte à votre annonce', 'Airbnb et Booking proposent un filtre « borne de recharge ». Préciser le type de borne, sa puissance et les conditions d’accès répond directement à la question du voyageur, aide à vous différencier et à soutenir votre tarif.'],
      ['La nuit fait l’essentiel', 'Un véhicule reste en général 10 à 14 heures à l’arrêt. À 3,7 kW, cela représente environ 37 à 52 kWh, soit de l’ordre de 200 à 300 km : de quoi repartir sereinement. Inutile de viser la puissance maximale.'],
      ['Obligatoire ou pas ?', 'Pour la plupart des gîtes et locations saisonnières, qui comptent quelques places seulement, la loi n’impose pas de borne. L’obligation concerne les parkings non résidentiels de plus de 20 places, par exemple un domaine regroupant plusieurs gîtes. En copropriété, le « droit à la prise » permet de demander l’installation sur sa place, à ses frais. L’installation est réalisée par un professionnel qualifié IRVE.'],
      ['Refacturer et rester protégé', 'La refacturation au kWh réellement consommé est la plus transparente. Prévenez votre assureur, expliquez l’usage de la borne dans le livret d’accueil et pilotez la puissance pour éviter que le disjoncteur saute en soirée.'],
    ],
    'faq' => [
      ['Puis-je gérer la borne sans être sur place ?', 'Oui : autorisation pour la durée du séjour, relevé de consommation et alertes sont accessibles à distance avec Spark Pilot.'],
      ['L’installation est-elle longue ?', 'Pour une ou deux places, elle va généralement de quelques heures à une journée. La distance au tableau électrique pèse le plus sur le coût.'],
    ],
  ],
  'golf' => [
    'sector' => 'Golf', 'pages' => 16,
    'title' => 'Le guide pour installer des bornes de recharge dans votre golf',
    'hook'  => 'Un parking plein pendant 4 à 5 heures : une opportunité en or.',
    'points' => ['Une clientèle déjà électrique', 'Ce que dit la loi, bornes adaptées à un club', 'Financer votre projet'],
    'seo_title' => 'Borne de recharge pour golf : guide 2026 (PDF gratuit)',
    'seo_desc'  => 'Obligations du parking, dimensionnement, accès membres et visiteurs : le livre blanc gratuit pour installer des bornes de recharge dans votre golf.',
    'h1' => 'Borne de recharge pour golf : le guide 2026',
    'intro' => [
      'Une partie de 18 trous, c’est 4 à 5 heures de voiture immobilisée sur votre parking : le temps idéal pour recharger sans recourir à des bornes rapides coûteuses. Ce livre blanc s’adresse aux directeurs et gestionnaires de clubs.',
    ],
    'sections' => [
      ['Un service pour vos membres et vos visiteurs', 'La recharge peut devenir un avantage membre par badge, un service payant pour les visiteurs ou faire partie d’une formule premium. Elle rend le club visible dans les applications de planification d’itinéraire et peut allonger le temps passé au clubhouse.'],
      ['Ce que dit la loi', 'Depuis le 1er janvier 2025, un parking non résidentiel de plus de 20 places doit disposer d’au moins un point de recharge par tranche de 20 places, dont un accessible PMR. La plupart des golfs comptent de 50 à 300 places. Des exceptions existent, notamment pour certaines PME ou en cas de travaux de réseau disproportionnés. L’installateur doit être qualifié IRVE.'],
      ['Dimensionner et piloter', 'Le nombre de bornes dépend de la taille du club et de la puissance disponible : le guide propose des configurations pour les 9, 18 et 27 trous. Un pilotage de l’énergie répartit la puissance entre les bornes et le clubhouse pour éviter les dépassements d’abonnement.'],
      ['Prévoir les travaux', 'Le génie civil est souvent le premier poste de coût lorsque le parking est éloigné du clubhouse. L’anticiper, par exemple lors d’une réfection du parking, permet de mutualiser les tranchées.'],
    ],
    'faq' => [
      ['Quelle énergie un joueur récupère-t-il ?', 'Environ 15 à 18 kWh pendant une partie de 4 à 5 heures à 3,7 kW, soit de l’ordre de 90 à 100 km.'],
      ['Peut-on réserver la recharge aux membres ?', 'Oui, par exemple avec des badges remis à l’accueil et des horaires d’accès définis dans la supervision.'],
    ],
  ],
  'collectivites' => [
    'sector' => 'Collectivités', 'pages' => 25,
    'title' => 'La recharge électrique, enjeu stratégique pour les collectivités',
    'hook'  => 'Le guide à l’usage des maires et des décideurs locaux.',
    'points' => ['Cadre réglementaire décrypté (LOM, DPEB)', 'Quel modèle juridique pour votre territoire ?', 'Financer et déployer efficacement'],
    'seo_title' => 'Bornes de recharge pour les communes : guide 2026 (PDF gratuit)',
    'seo_desc'  => 'LOM, AFIR, SDIRVE, montages juridiques et financement : le livre blanc gratuit sur la recharge électrique à l’usage des maires et des élus.',
    'h1' => 'Bornes de recharge pour les collectivités : le guide des élus 2026',
    'intro' => [
      'La recharge électrique est devenue un enjeu de service public : équité d’accès, attractivité du territoire, obligations légales et décarbonation. Le privé investit les zones à fort trafic ; les territoires ruraux, les bourgs-centres et les quartiers sans stationnement privé dépendent souvent de l’action publique.',
    ],
    'sections' => [
      ['Un cadre réglementaire à plusieurs étages', 'La LOM impose, depuis le 1er janvier 2025, un point de recharge par tranche de 20 places aux parkings non résidentiels de plus de 20 places, y compris ceux des collectivités. La directive européenne sur la performance des bâtiments renforcera ces exigences. Le règlement AFIR fixe une qualité de service aux points publics : paiement par carte sans abonnement, prix lisible et interopérabilité.'],
      ['Choisir le bon montage', 'Marché public, délégation de service public ou appel à initiative privée : le montage détermine l’investissement public, la répartition des risques et le contrôle de la collectivité. Avant d’intervenir, il faut en général constater la carence de l’initiative privée. Le guide détaille les points de vigilance contractuels, dont la réversibilité.'],
      ['Bornes lentes ou rapides', 'Les bornes en courant alternatif (7,4 à 22 kW) conviennent aux stationnements longs ; les bornes en courant continu à la longue distance et aux parkings à forte rotation. Un projet bien dimensionné combine les deux, avec un pilotage de la puissance pour limiter les coûts de raccordement.'],
      ['Financer et planifier', 'Le guide présente le programme Advenir, la valorisation des kWh délivrés, les redevances d’occupation et les aides locales, ainsi que le rôle du schéma directeur (SDIRVE) pour justifier et coordonner le déploiement.'],
    ],
    'faq' => [
      ['Qui détient la compétence recharge ?', 'La compétence est communale à l’origine ; elle peut être transférée à un EPCI, à un syndicat d’énergie ou à une autorité organisatrice. Les métropoles l’exercent obligatoirement.'],
      ['Pourquoi exiger OCPP dans le cahier des charges ?', 'Ce standard ouvert facilite le changement d’opérateur ou de logiciel et protège la réversibilité sur la durée du contrat.'],
    ],
  ],
    ];
}

function sk_lb_cover(string $k): string { return '/assets/images/livres-blancs/mockup-' . $k . '.webp?v=2'; }

// Encart de renvoi vers la page d'un guide (français uniquement).
function sk_lb_promo(string $key): string {
    if (function_exists('lang') && lang() !== 'fr') return '';
    $g = sk_livres_blancs()[$key] ?? null;
    if (!$g) return '';
    $e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    return '<aside style="display:flex;flex-wrap:wrap;gap:20px;align-items:center;background:var(--bg-off,#faf8f5);border:1px solid var(--border);border-radius:18px;padding:22px 24px;margin:40px 0 0;">'
        . '<img src="' . sk_lb_cover($key) . '" alt="" width="120" height="120" loading="lazy" style="width:120px;height:120px;object-fit:contain;"/>'
        . '<div style="flex:1;min-width:220px;"><div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--orange);margin-bottom:6px;">Livre blanc gratuit · ' . $e($g['sector']) . '</div>'
        . '<div style="font-family:var(--font-display);font-weight:800;font-size:1.1rem;line-height:1.3;color:var(--dark);margin-bottom:12px;">' . $e($g['title']) . '</div>'
        . '<a href="/livre-blanc/' . $key . '/" style="display:inline-block;background:var(--orange);color:#fff;text-decoration:none;padding:11px 20px;border-radius:10px;font-size:14px;font-weight:700;">Découvrir le guide →</a></div></aside>';
}

}
