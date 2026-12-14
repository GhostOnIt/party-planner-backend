<?php
// Review drafts only: never overwrite production legal pages from this script.
require '/var/www/vendor/autoload.php';
$app = require '/var/www/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!app()->environment('staging')) { fwrite(STDERR, "Staging only.\n"); exit(2); }
$contact = '<p>ETS GROBURO, 344 Av. Dr CARDORELLE — Raffinerie, Pointe-Noire, République du Congo.</p>';
$draft = '<p><strong>Brouillon de relecture — non publié en production.</strong> Les coordonnées électroniques et les informations signalées ci-dessous restent à compléter.</p>';
$privacy = $draft.$contact.<<<'HTML'
<h2>1. Qui traite vos données ?</h2>
<p>ETS GROBURO édite Party Planner. L’organisateur qui ajoute les données de ses invités doit également les informer de l’utilisation de leurs coordonnées pour son événement et disposer des autorisations nécessaires.</p>
<h2>2. Données utilisées et finalités</h2>
<ul><li>Compte : nom, e-mail, téléphone éventuel et informations de connexion pour identifier l’utilisateur et sécuriser l’accès.</li><li>Événements : titres, dates, lieux, invités, réponses RSVP, tâches, budgets et contenus fournis pour organiser l’événement.</li><li>Invitations : coordonnées des destinataires, liens de réponse, état des réponses et informations de présence.</li><li>Paiements : références, montant, opérateur et état de la transaction pour gérer l’abonnement. Les instructions de paiement sont traitées avec l’opérateur concerné.</li><li>Support et sécurité : messages adressés à l’équipe et journaux techniques nécessaires au diagnostic et à la prévention des abus.</li></ul>
<h2>3. Données des invités et photos</h2>
<p>Ne transmettez que les données utiles à votre événement. Les informations alimentaires et les photos peuvent révéler des informations personnelles ; vérifiez les autorisations avant leur ajout ou leur partage. Les collaborateurs disposent des accès liés à leurs permissions. Les destinataires d’un lien d’invitation ou de partage doivent le conserver confidentiel.</p>
<h2>4. Destinataires et prestataires</h2>
<p>Les données sont accessibles aux personnes autorisées pour l’événement et à l’équipe technique selon ses besoins d’intervention. Les services techniques comprennent Vercel, Railway, Amazon Web Services et Cloudflare. Les invitations et paiements sont transmis aux prestataires de communication et de paiement activés pour le service.</p>
<p><strong>À compléter avant publication :</strong> liste définitive des prestataires de communication, pays de traitement et garanties des transferts hors du Congo.</p>
<h2>5. Durées de conservation</h2>
<p>Les informations de compte et d’événements servent à fournir le service pendant leur utilisation. Les sauvegardes PostgreSQL ont une politique technique de rétention de 90 jours ; elles peuvent donc contenir temporairement des informations retirées de l’application.</p>
<p><strong>À valider avant publication :</strong> durées par catégorie pour les comptes inactifs, événements terminés, transactions, journaux et demandes de support, ainsi que le traitement des demandes de suppression dans les sauvegardes.</p>
<h2>6. Stockage nécessaire et mesure d’audience</h2>
<p>Le service utilise des cookies et le stockage du navigateur pour la connexion et les préférences. La mesure d’audience facultative est bloquée sans accord. Le bouton « Confidentialité et cookies » permet d’accepter, de refuser ou de modifier ce choix. Le choix est conservé au maximum 180 jours dans le navigateur. L’acceptation ne déclenche aucune mesure si aucun outil n’est configuré.</p>
<h2>7. Sécurité et demandes relatives aux données</h2>
<p>Les échanges publics utilisent HTTPS. Le stockage des médias reste privé ; les accès sont contrôlés par l’application et des liens temporaires. Vous pouvez demander des informations sur vos données et solliciter leur rectification ou leur suppression, sous réserve des obligations applicables et de la vérification de votre identité. Pour une invitation, contactez également son organisateur.</p>
<p>Les demandes peuvent être adressées par courrier à ETS GROBURO à l’adresse ci-dessus. <strong>L’e-mail dédié reste à renseigner avant publication.</strong></p>
<h2>8. Cadre et évolutions</h2>
<p>Le texte de référence congolais est la loi n° 29-2019 du 10 octobre 2019 portant protection des données à caractère personnel. Les informations de cette page doivent être adaptées aux traitements effectivement réalisés et mises à jour lorsque le service évolue.</p>
HTML;
$terms = $draft.$contact.<<<'HTML'
<h2>1. Service proposé</h2>
<p>Party Planner permet de préparer des événements, gérer invités et réponses RSVP, organiser les tâches et collaborateurs, suivre les budgets et partager des photos selon les possibilités du forfait utilisé. La plateforme fournit un outil d’organisation ; l’organisateur reste responsable du déroulement de son événement.</p>
<h2>2. Compte et sécurité</h2>
<p>Fournissez des informations exactes, protégez vos identifiants et codes de vérification, et n’utilisez que les comptes auxquels vous êtes autorisé à accéder. Chaque membre doit utiliser ses propres accès. Signalez sans délai un accès suspect à l’équipe.</p>
<h2>3. Forfaits et paiements</h2>
<p>Le prix, la devise, les quotas et les fonctionnalités applicables sont ceux présentés au moment de la souscription. La confirmation du paiement dépend du retour de l’opérateur. Avant de renouveler une opération incertaine, consultez son statut pour éviter les paiements répétés.</p>
<p><strong>À valider avant publication :</strong> règles de renouvellement, résiliation, remboursement, facturation, traitement des doublons et recours en cas de paiement non abouti. Les prix de test du staging ne constituent pas l’offre commerciale de production.</p>
<h2>4. Invités, collaborateurs et contenus</h2>
<p>Vous déterminez qui reçoit une invitation et quelles permissions sont accordées aux collaborateurs. Vérifiez les coordonnées des destinataires avant l’envoi. Vous devez avoir le droit d’utiliser les données, textes et photos ajoutés. N’envoyez pas d’invitations non sollicitées en masse et ne publiez pas de contenu illicite, trompeur ou portant atteinte aux droits d’autrui.</p>
<p>Vous conservez vos droits sur vos contenus et autorisez les traitements techniques nécessaires à leur stockage et à leur présentation aux destinataires autorisés. Les marques et éléments propres à Party Planner ne peuvent être réutilisés sans autorisation.</p>
<h2>5. Disponibilité et assistance</h2>
<p>Des interruptions peuvent survenir pour maintenance ou en cas d’incident. Les e-mails et paiements dépendent également de prestataires externes. Pour les opérations essentielles le jour de l’événement, préparez une solution de secours adaptée, telle qu’un export de la liste des invités.</p>
<h2>6. Suspension, suppression et données</h2>
<p>Les usages abusifs ou les tentatives d’accès non autorisées peuvent conduire à des mesures de protection. Les modalités de suppression du compte et de restitution des contenus doivent être précisées avant publication. Consultez la politique de confidentialité pour les traitements de données personnelles.</p>
<h2>7. Contact et version applicable</h2>
<p>Vous pouvez écrire à ETS GROBURO à l’adresse ci-dessus. <strong>L’e-mail de support et les modalités de traitement des réclamations restent à compléter.</strong> Les évolutions importantes des conditions doivent être présentées aux utilisateurs concernés avec une version datée.</p>
HTML;
Illuminate\Support\Facades\DB::transaction(function () use ($privacy, $terms) {
    foreach (['privacy' => ['Politique de confidentialité — brouillon', $privacy], 'terms' => ['Conditions générales d’utilisation — brouillon', $terms]] as $slug => [$title, $content]) {
        App\Models\LegalPage::updateOrCreate(['slug' => $slug], ['title' => $title, 'content' => $content, 'is_published' => true]);
    }
});
echo "Two legal review drafts updated in staging only.\n";
