<?php
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

global $frontend, $langs, $db;
?>
<?php /* <div class='rev_slider_wrapper fullwidthbanner-container'>
    <div id='rev_slider' class='rev_slider fullwidthabanner' data-version='5.4.8'>
        <ul>
            <?php $elementi = $db->select('sliders', 'A', "lang='{$langs->frontend_lang}' AND active=1 ORDER BY sorting");
            foreach ($elementi as $e) { ?>
                <li data-transition="fade" data-delay="<?= !empty($e['delay']) ? "{$e['delay']}" : '3000' ?>" data-title="" <?= !empty($e['link_url']) ? "data-link='{$e['link_url']}'>" : '' ?>>
                    <img src="<?= UPLOADURL . 'slider/' . $e['filepath'] ?>" alt="<?= $e['alt'] ?>" data-bgposition="center top" data-ease="Linear.easeNone" data-bgpositionend="center top" data-bgrepeat="no-repeat">
                </li>
            <?php } ?>
        </ul>
    </div>
</div> */ ?>

<div class="container wrap-content mt-5 p-5 pe-lg-4">

    <div class="row row-content ms-lg-5">
        <div class="col-12 col-lg-9 mb-4 mb-lg-0">
            <div class="image-container">
                <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img_nov_video.jpg" alt="fondazione comoli ferrari">
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="row">
                <div class="col-6 col-lg-12">
                    <div class="square-container mb-4">
                        <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/sede.jpg" alt="sede comoli">
                    </div>
                </div>
                <div class="col-6 col-lg-12">
                    <div class="square-container-text text-end d-flex align-items-md-end p-1 p-md-4">
                        <p id="futuro" class="text-white m-0 raleway"></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-white mt-4"></div>

    </div>
    <!-- -->
    <div class="row ms-md-5">
        <div class="col-12 col-lg-8">
            <div class="pt-2 pt-xl-5 d-md-flex">
                <h2 class="me-3 me-xl-5 mb-1 ovo">uno scenario</h2>
                <h2 class="me-3 me-xl-5 mb-1 ovo">un obiettivo</h2>
                <h2 class="mb-1 ovo">un impegno</h2>
            </div>
            <h1 class="mb-0 title-team raleway">IL FUTURO<br>CI IMPORTA.</h1>
        </div>
        <div class="col-12 col-lg-4 custom-image-container">
            <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/anastasia.jpg" alt="Anastasia" class="custom-image">
        </div>
        <div class="col-lg-10 col-12">
            <div class="row bg-white justify-content-between custom-bg-row">
                <div class="col-10 col-lg-9 p-0">
                    <div class="p-4">
                        <p class="m-0 pb-4 border-bottom border-dark ovo">
                            <em>Creare la <b>Fondazione Comoli Ferrari</b> è la formalizzazione istituzionale di una specifica attenzione, per essere ancora più efficaci in tutte quelle attività che danno un importante significato al nostro lavoro. È un ulteriore modello di network per incidere maggiormente sul cambio di modello di pensiero non solo professionale ma soprattutto personale che vede la persona al centro di attenzioni, stimoli, sollecitazioni, imprese. Di valore. Che guarda a tutti quelli che vale la pena di osservare, di affiancare, con i quali costruire e condividere imprese. Di valore.<br><br>

                            <b>Il futuro c’importa.</b> Siamo impegnati da tempo per modellarlo consci che non possiamo farlo da soli. Questo va ampiamente al di là del nostro attuale quotidiano e richiede una attenzione a tutti gli aspetti della qualità della vita.
                            Abbiamo una storia talmente lunga (e coerente) che ci obbliga a continuare impegnarci totalmente.
                            </em></p>
                        <p class="text-end raleway"><b>Anastasia Ferrari</b><br>Presidente della Fondazione Comoli Ferrari</p>
                    </div>
                </div>
                <div class="col-2 col-lg-3 p-2 pe-md-4 pb-md-4 d-flex justify-content-end align-items-end">
                    <a id="territorio" href="#">
                        <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/play.png" alt="play">
                    </a>
                </div>
            </div>
        </div>

        <!-- Modal per territorio -->
        <div id="videoModalTerritorio" class="modal">
            <div class="modal-content">
                <iframe id="videoTerritorio" width="560" height="400" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>

        <div class="border-white mt-4"></div>
    </div>

    <div class="row ms-md-5">
        <div class="col-12 col-lg-8 pe-0">
            <div class="pt-2 pt-xl-5 d-md-flex">
                <h2 class="me-3 me-xl-5 mb-1 ovo">una visione</h2>
                <h2 class="me-3 me-xl-5 mb-1 ovo">una storia</h2>
                <h2 class="mb-1 ovo">un carattere</h2>
            </div>
            <h1 class="mb-0 title-team raleway" style="">IL TERRITORIO<br>BENE COMUNE.</h1>
        </div>
        <div class="col-12 col-lg-4 custom-image-container">
            <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/paolo.jpg" alt="Paolo" class="custom-image">
        </div>
        <div class="col-lg-10 col-12">
            <div class="row bg-white justify-content-between custom-bg-row">
                <div class="col-10 col-lg-9 p-0">
                    <div class="p-4">
                        <p class="m-0 pb-4 border-bottom border-dark ovo"><em>Condividere un modello sociale è anche un complesso processo di integrazione al quale siamo mentalmente preparati avendo integrato nella nostra storia imprese e individui decisamente diversi che si sono ritrovati in un obiettivo comune: 
                        <b>avere successo essendo utili.</b> Con una spiccata attenzione ai territori che ci ospitano da quasi cent’anni.
                        Ci caratterizziamo per l’approccio pragmatico a stili di vita, di impresa, di gestione dei beni pubblici in ottica ESG ma soprattutto per lo sviluppo di progetti di elevato valore per la comunità con importanti partnership, la creazione di nuove competenze con rilevanti università ed enti di formazione, la progettazione partecipata, la sicurezza e la valorizzazione dei dati, la progettazione e la massimizzazione delle esperienze di tutti gli stakeholder.<br><br>
                        Essere un partner che risolve, su cui contare, significa per noi <b>navigare la complessità senza difficoltà</b>, unire alla competenza tecnica una esperienza concreta, una capacità gestionale di livello, per l’attenzione al sociale che ci caratterizzano dal 1929.
                        </em></p>
                        <p class="text-end raleway"><b>Paolo Ferrari</b></p>
                    </div>
                </div>
                <div class="col-2 col-lg-3 p-2 pe-md-4 pb-md-4 d-flex justify-content-end align-items-end">
                    <a id="individuo" href="#">
                        <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/play.png" alt="play">
                    </a>
                </div>
            </div>
        </div>
        <div class="border-white mt-4"></div>
    </div>

<!-- Modal per individuo -->
<div id="videoModalIndividuo" class="modal">
    <div class="modal-content">
        <iframe id="videoIndividuo" width="560" height="400" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
</div>
 
    <div class="row ms-md-5">
        <div class="col-12 col-lg-8">
            <div class="pt-2 pt-xl-5 d-md-flex">
                <h2 class="me-3 me-xl-5 mb-1 ovo">le culture</h2>
                <h2 class="me-3 me-xl-5 mb-1 ovo">il lavoro</h2>
                <h2 class="mb-1 ovo">le competenze</h2>
            </div>
            <h1 class="mb-0 title-team raleway">L'INDIVIDUO<br>AL CENTRO.</h1>
        </div>
        <div class="col-12 col-lg-4 custom-image-container">
            <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/margherita.jpg" alt="Margherita" class="custom-image">
        </div>
        <div class="col-lg-10 col-12">
            <div class="row bg-white justify-content-between custom-bg-row">
                <div class="col-10 col-lg-9 p-0">
                    <div class="p-4">
                        <p class="m-0 pb-4 border-bottom border-dark ovo"><em>L’individuo al centro è <b>un lavoro in team</b> che richiede passione ma anche abilità: che si imparano, e per questo cerchiamo continuamente nuovi talenti, i più bravi, perché è per loro che vogliamo essere attrattivi. Solo con i più bravi possiamo pensare di diventare ancora più bravi, e il momento che stiamo vivendo lo richiede.
                        Competenze che si integrano, competenze che si creano. Passioni che spesso si condividono.
                        Sono <b>le persone che creano gli eventi</b> e contare sul team è la chiave del successo. Anche per la Fondazione.<br><br>

                        Da quando mi occupo di comunicazione cerco di concentrarmi sempre di più sul dialogo e come imprenditrice sulla capacità di fare e far fare. Parlare con tutti ma soprattutto ascoltare è un impegno costante per quanto complesso; creare scenari e modelli e raccontarli è alla base del coinvolgimento. Ma il <b>contagio del comportamento</b> continua a essere l’elemento di valore di qualunque tipo di impresa. Per questo la nostra identity è fatta di <b>azioni e attenzioni</b>: attenzione alle persone, attenzione in particolare all’impatto sull’ambiente, sull’ambiente che dobbiamo creare, superando ogni volta, di quel poco le aspettative.
                        </em></p>
                        <p class="text-end raleway"><b>Margherita Ferrari</b></p>
                    </div>
                </div>
                <div class="col-2 col-lg-3 p-2 pe-md-4 pb-md-4 d-flex justify-content-end align-items-end">
                    <a id="progetti2" href="#">
                        <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/play.png" alt="play">
                    </a>
                </div>
            </div>
        </div>
        <div id="about-us" class="border-white mt-4"></div>
    </div>

    <!-- Modal per progetti -->
    <div id="videoModalProgetti" class="modal">
        <div class="modal-content">
            <iframe id="videoProgetti" width="560" height="400" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>

</div>

<div class="container wrap-content px-4">
    <div class="row ms-4 ms-lg-5 me-1 ps-0 ps-lg-5 pt-lg-4">
        <h2 class="mb-2 ovo ps-0">About us</h2>
    </div>
    <div class="row ms-4 ms-lg-5 me-1 px-0 px-lg-5">
        <div class="col-12 col-lg-10 ps-0">
            <p class="raleway text-white">La Fondazione Comoli Ferrari nasce per valorizzare ulteriormente l’attenzione dell’azienda a tutte quelle attività che hanno un significativo impatto su un vasto panorama di persone e su beni di pubblica utilità destinati a migliorare la qualità della vita.<br>
            Negli ultimi anni in particolare Comoli Ferrari, uno dei principali distributori italiani di soluzioni per l’impiantistica, ha attivato un nuovo percorso che ha messo al centro l’individuo con i suoi bisogni e considerato le tecnologie come elemento abilitante per lo sviluppo di nuovi servizi in ambito Home, Building, Industry e City e Marine, incrementando la sostenibilità, l’efficientamento energetico.<br>
            La Fondazione Comoli Ferrari è quindi diventata l’evoluzione naturale di questo progetto per affiancare alla ricerca tecnologica di soluzioni di elevato valore per l’individuo, la ricerca sociologica e la conseguente analisi specialistica per migliorare la comprensione delle diverse dinamiche che caratterizzano il quotidiano di milioni di persone.<br>
            Inoltre, nella Fondazione, confluiranno progressivamente le attività sociali di Comoli Ferrari spa che hanno caratterizzato l’azione del gruppo dal 1929.<br>
            Ogni anno Comoli, Ferrari & C. spa destinerà parte del suo utile al Fondo di Dotazione della Fondazione Comoli Ferrari per sostenere i progetti selezionati.
            </p>
        </div>
    </div>
</div>

<div id="progetti" class="container wrap-content p-0 pt-5" style="margin-bottom:60px;">
 
    <?php
    include_once(APP . "lib/news.class.php");
    $news = new News();
    ?>

    <div class="row ms-lg-5 me-1 px-5">
        <h2 class="mb-2 ovo">i nostri Progetti:</h2>
    </div>
    <div class="border-white2 me-5"></div>

    
    <div class="row p-5 pt-0 m-auto">
        <div class="col-md-12 col-sm-12 col-lg-12 px-0">
		
				<!-- X_FUTURE: Un futuro nella città -->
                <div class="oc-item">
                    <div class="row mt-4 ms-lg-5 me-1">
                        <h1 class="raleway fw-bold">X_FUTURE: Un futuro nella città</h1>
                    </div>
                    <div class="entry mb-0">
                        <div class="row">
                            <div class="col-12 col-lg-6 mb-0">
                                <div class="entry-image">                                    
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/X-FUTURE_-sito-fondazione_01-01.jpg" alt="X_Future">
                                        </div>
                                        <div class="col-6">
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/X-FUTURE_-sito-fondazione_01-02.jpg" alt="X_Future">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">                                            
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/X-FUTURE_-sito-fondazione_01-03.jpg" alt="X_Future">
										</div>
                                        <div class="col-6">
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/X-FUTURE_-sito-fondazione_01-04.jpg" alt="X_Future">
                                        </div>
                                    </div>
									<?php /*
                                    <div class="row pt-4">
                                        <div class="col-12">                                            
                                            <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/XFUTURE_sito-fondazione_02-01.jpg" alt="X_Future">                                            
                                        </div>
                                    </div>
									*/ ?>
                                    <div class="row pt-4">
                                        <div class="col-12">
                                            <a id="video3" href="#">
                                                <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/XFUTURE_sito-fondazione_02-02.jpg" alt="Video X_Future">
                                            </a>
                                        </div>
										<div class="col-12 mt-4">
                                            <a target="_blank" href="https://www.novaraxfuture.it/">
                                                <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/PIEDE_SITO2.png" alt="X_Future">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 px-3 px-lg-5 d-flex flex-column justify-content-center">
                                
								<h2 class="text-white raleway mb-4">
								
                                    <strong>
										Sei uno studente tra i 15 e i 19 anni<br>
										che vuole contribuire con idee creative<br>
										al futuro di Novara?<br>										
										<a href="https://www.novaraxfuture.it/iscriviti" class="text-white" target="_blank">Cerchiamo te, iscriviti subito 
											<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
											  <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
											</svg>
										</a>
									</strong>
								</h2>	
								
                                <p class="text-white raleway mb-0">
		            			X_FUTURE: UN FUTURO NELLA CITTÀ è un <strong>progetto pluriennale</strong> promosso
                                dalla <strong>Fondazione Comoli Ferrari</strong> con il patrocinio della Provincia di Novara e in
                                collaborazione con la Città di Novara e l'Ufficio Scolastico Territoriale. Nasce prendendo
                                ispirazione da tre grandi vocazioni dell'<strong>Ingegnere Giampaolo Ferrari</strong>, che, da sempre, ha
                                voluto coniugare - come una strada maestra - con la propria attività di imprenditore: <strong>il
                                futuro, le persone, Novara</strong>. Un impegno civico di grande valore che ha costantemente
                                esercitato e ancora vivo nella memoria di chi lo ha conosciuto.
                                <br><br>
                                <strong>Sei uno studente tra i 15 e 19 anni che vuole contribuire con idee creative al futuro
                                della città di Novara? Cerchiamo proprio te!</strong> L'iniziativa, infatti, ha l'obiettivo di <strong>rendere
                                i giovani protagonisti attivi del cambiamento</strong>, invitandoli a esplorare, immaginare e
                                raccontare la propria città attraverso percorsi creativi, culturali e tecnologici che possano
                                mettere concretamente a loro disposizione, gratuitamente, strumenti utili a concretizzare le
                                idee.
                                <br><br>
                                I laboratori sono curati da professionisti altamente riconosciuti nei rispettivi ambiti: il team
                                di <strong>Matteo Ufocinque Capobianco</strong> per le arti visive e urbane, la <strong>Scuola del Teatro
                                Musicale</strong> per il percorso teatrale e performativo, <strong>Alessandro Barbaglia</strong> per la scrittura
                                creativa e narrativa.
                                <br><br>
                                Il progetto avrà <strong>avvio lunedì 12 gennaio</strong> e prevede incontri settimanali cadenzati. Si
                                svilupperà fino al 2029 e coinvolgerà progressivamente l'intera comunità cittadina in un
                                processo di co-progettazione del proprio futuro, valorizzando energie, competenze e
                                visioni diffuse.
                                <br><br>
                                L'organizzazione e la direzione scientifica sono affidate al <strong><a class="text-white" href="https://www.forumfuturoquotidiano.it/it/">Forum del Futuro Quotidiano
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                                </svg>
                                </a></strong>, che coordina metodologia, contenuti e attività, con un approccio fondato
                                sulla partecipazione e sull'apprendimento esperienziale.
                                <br><br>
                                Gli esiti dei laboratori confluiranno in eventi pubblici, installazioni e performance diffuse sul
                                territorio, <strong>lungo tutta la settimana dal 10 al 16 aprile 2026</strong>, restituendo alla città il punto
                                di vista delle nuove generazioni e originando nuove occasioni di dialogo tra scuole,
                                istituzioni e cittadini.
                                <br><br>
                                Iscriviti sul sito: 
                                <a class="text-white" href="https://www.novaraxfuture.it/"><strong>https://www.novaraxfuture.it/</strong>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                                </svg></a><br>
                                Per ulteriori dettagli e informazioni sulle attività, scrivi a <a class="text-white" href="mailto:info@novaraxfuture.it"><strong>info@novaraxfuture.it</strong> 
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                                </svg></a>
                                </p>
                            </div>
                        </div>
                    </div>
					<div id="about-us" class="border-white mt-4"></div>
                </div>
                <!-- Fine X_Future-->

                <!-- Progetto 1 -->
                <div class="oc-item">
                    <div class="row mt-4 ms-lg-5 me-1">
                        <h1 class="raleway fw-bold">FUORICLASSE summer camp</h1>
                    </div>
                    <div class="entry mb-0">
                        <div class="row">
                            <div class="col-12 col-lg-6 mb-0">
                                <div class="entry-image">                                    
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/FuoriClasse_1a.jpg" alt="Fuoriclasse">
                                        </div>
                                        <div class="col-6">
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/FuoriClasse_2a.jpg" alt="Fuoriclasse">
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">                                            
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/FuoriClasse_3a.jpg" alt="Fuoriclasse">
										</div>
                                        <div class="col-6">
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/FuoriClasse_4a.jpg" alt="Fuoriclasse">
                                        </div>
                                    </div>
									
                                    <div class="row">
                                        <div class="col-12">                                            
                                            <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/FuoriClasse_xl2.jpg" alt="Fuoriclasse">                                            
                                        </div>										
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 px-3 px-lg-5 d-flex flex-column justify-content-center">
								
                                <p class="text-white raleway mb-4">
									Il progetto FUORICLASSE summer camp nasce dall’analisi di un bisogno concreto sul territorio novarese: offrire a bambini e ragazzi con disabilità luoghi e attività di svago nel periodo estivo, quando, i centri tradizionali, spesso non hanno possibilità di accoglierli. 
                                    Da qui nasce l’idea di dare avvio a un centro estivo, completamente gratuito per le famiglie con minori affetti da disabilità, che applicasse il metodo “Dynamo Camp” della terapia ricreativa, che sin pone come obiettivo quello di migliorare il benessere fisico, cognitivo, emotivo e sociale dei giovani partecipanti…e delle proprie famiglie.
                                    <br><br>
                                    Il progetto è frutto di una rete territoriale solida: Dynamo Camp fornisce metodologia e formazione; ANGSA contribuisce con competenza specialistica e supporto nella preparazione dello staff; il Comune di Novara offre guida e conoscenza delle fragilità locali; la realtà artistica Top Dance and Show, guidata da Tiziana Napoli, cura la progettazione di laboratori creativi e attività esperienziali. Il campo, ospitato nella Scuola Primaria Peretti-Vignale dal 30 giugno al 18 luglio, ha accolto 20 ragazzi tra i 9 e i 16 anni, proponendo un percorso narrativo e artistico immersivo, fatto di danza, musica, teatro, ceramica, sport e giochi, con l’obiettivo di rendere ogni partecipante protagonista in un ambiente sicuro, inclusivo e gioioso.
                                    <br><br>
                                    Fuoriclasse ha rappresentato così un progetto pilota per Novara, nato da un modello di collaborazione tra profit e non profit, e orientato a costruire nuove opportunità di crescita, divertimento e partecipazione per minori con fragilità, con la prospettiva di diventare un riferimento stabile per il territorio.
                                </p>  

                                <h2 class="text-white raleway">
                                    <strong>
                                        3 settimane<br>
                                        22 tra ragazzi e ragazze Fuoriclasse<br>
                                        30 volontari<br>
                                        21 professionisti specializzati<br>
                                        105 ore di volontariato<br>
                                        E…2000 sorrisi.
                                    </strong>
                                </h2>

                            </div>
                        </div>
                    </div>
					<div id="about-us" class="border-white mt-4"></div>
                </div>
                <!-- Fine Progetto 1 -->

                <!-- Progetto 2 -->
                <div class="oc-item">
                    <div class="row mt-4 ms-lg-5 me-1">
                        <h1 class="raleway fw-bold">Progetto IN SOSPESO</h1>
                    </div>
                    <div class="entry mb-0">
                        <div class="row">
                            <div class="col-12 col-lg-6 mb-0">
                                <div class="entry-image">  
                                    
                                    <div class="row mb-4">
                                        <div class="col-12">                                            
                                            <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/sosp_xl1.jpg" alt="Sospeso">                                            
                                        </div>										
                                    </div>
                                   
                                    <div class="row mb-4">
                                        <div class="col-6">                                            
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/sosp_2.jpg" alt="Sospeso">
										</div>
                                        <div class="col-6">
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/sosp_5.jpg" alt="Sospeso">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">                                            
                                            <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/sosp_xl2.jpg" alt="Sospeso">                                            
                                        </div>										
                                    </div>
                                   
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 px-3 px-lg-5 d-flex flex-column justify-content-center">
								
                                <p class="text-white raleway mb-0">
									Il progetto pilota <strong>“In sospeso. Ritrovarsi per ripartire insieme”</strong>, promosso da Sbulloniamo Insieme APS nasce grazie 
                                    al sostegno della <strong>Fondazione Comoli Ferrari</strong> e della <strong>Fondazione Banca Popolare di Novara</strong> e mira a trasformare la sospensione scolastica in un’opportunità di crescita e 
                                    reinserimento sociale per studenti delle scuole secondarie di primo grado di Novara, in questo caso specifico, per i ragazzi del Convitto 
                                    Nazionale Carlo Alberto e l’I.C.R.L. Montalcini.<br> 
                                    Il modello d’intervento, ispirato alle “classes relais” francesi, <strong>combina Terapia Espressiva Integrata</strong> (TEI) e 
                                    <strong>Cittadinanza Attiva</strong>, articolandosi in tre fasi:
                                </p> 
                                    <ul class="text-white" style="padding-left:15px;">
                                        <li>il laboratorio creativo “Lo Sblocco”, per favorire l’espressione emotiva attraverso arte, musica, danza e teatro;</li>
                                        <li>il “Cerchio di Ascolto – Il Ponte”, guidato da educatori e psicologi per sviluppare consapevolezza emotiva e nuovi comportamenti;</li>
                                        <li>l’integrazione nella comunità scolastica, attraverso attività di servizio e cittadinanza attiva.</li>
                                    </ul>
                                <p class="text-white raleway mb-0">    
                                    Il progetto coinvolge un “team multidisciplinare” di psicologi, arteterapeuti, educatori e mediatori familiari, supportato da una rete di volontari locali, e 
                                    prevede un rigoroso “sistema di monitoraggio e valutazione” dei progressi emotivo-comportamentali e del clima scolastico. Gli obiettivi principali includono 
                                    il reinserimento positivo dei ragazzi, la prevenzione del disagio e del bullismo, lo sviluppo di competenze creative e relazionali, e il rafforzamento del 
                                    senso di responsabilità collettiva, trasformando l’errore in occasione di crescita e favorendo una narrazione positiva della sanzione.
                                    <br><br>
                                    “La nostra famiglia ci ha trasmesso l’importanza della responsabilità nei confronti delle nuove generazioni, e noi intendiamo portarla avanti. 
                                    Da qui la scelta di investire su di esse con il nostro impegno verso il sociale, per aiutare anche quelle più fragili ad affrontare le sfide che 
                                    incontreranno lungo il proprio cammino. Le nuove generazioni hanno bisogno di essere ascoltate e accolte e riteniamo che questo progetto sia un 
                                    modo di trasformare il concetto di ‘punizione’ in opportunità di crescita. È importante cambiare la narrazione: la differenza tra conseguenze e 
                                    punizioni insegna a sviluppare il concetto di responsabilità.” Ha dichiarato Anastasia Ferrari, Presidente della Fondazione Comoli Ferrari.
                                </p>
                            </div>
                        </div>
                    </div>
					<div id="about-us" class="border-white mt-4"></div>
                </div>
                <!-- Fine Progetto 2 -->

                <!-- La Fondazione Comoli Ferrari con Radio Dynamo. -->
                <div class="oc-item">
                    <div class="row mt-4 ms-lg-5 me-1">
                        <h1 class="raleway fw-bold">La Fondazione Comoli Ferrari con Radio Dynamo.</h1>
                    </div>
                    <div class="entry mb-0">
                        <div class="row">
                            <div class="col-12 col-lg-6 mb-0">
                                <div class="entry-image">
                                    <?php /* <a href="<?= SITEURL ?>it/News/<?= $n['slug'] ?>" data-lightbox="image"><img class="image_fade" src="<?= $img ?>" alt=""></a> */?>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/foto_dynamo.jpg" alt="">
                                        </div>
                                        <div class="col-6">
                                            <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                <p class="text-white m-0 raleway"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <a href="https://www.radiodynamo.it/" target="_blank">
                                                <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/logo_dynamo.jpg" alt="">
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                <p class="text-white m-0 raleway"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row pt-4">
                                        <div class="col-12">
                                            <a id="video" href="#">
                                                <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img_video.jpg" alt="video_dynamo">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row pt-4">
                                        <div class="col-12">
                                            <a id="video2" href="#">
                                                <img src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img_video_indimenticabili.jpg" alt="video2_dynamo">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 px-3 px-lg-5 d-flex flex-column justify-content-center">
                                <?php /* <div class="entry-title title-xs nott">
                                    <h3><a href="<?= SITEURL ?>it/News/<?= $n['slug'] ?>"><?= $n['title'] ?></a></h3>
                                </div>
                                <ul class="entry-meta clearfix">
                                    <li><?= date('d', $data_unix) ?> <?= date('F', $data_unix) ?> <?= date('Y', $data_unix) ?></li>
                                </ul>
                                <div class="entry-content mt-0">
                                    <p><?= cleanOut($n['abstract']) ?></p>
                                </div> */ ?>
                                <!-- <h3 class="ovo">“Il nido che vorrei”
                                Consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud.</h3> -->
                                <p class="text-white raleway mb-0">
                                    Il contributo di Fondazione Comoli Ferrari consente la realizzazione dell’attività di tutto un anno sia al Camp di Limestre che su tutto il territorio nazionale e permetterà a oltre 7.000 persone di beneficiare di uno spazio in cui poter esprimere liberamente le proprie idee, passioni e talenti nonché scoprire e sviluppare le proprie capacità creative.<br><br>

                                    La Fondazione Dynamo Camp ETS offre gratuitamente, dal 2007, programmi di Terapia Ricreativa a bambini e ragazzi dai 6 ai 17 anni, affetti da patologie gravi o croniche, alle loro famiglie e ai fratelli e sorelle sani. Le attività si svolgono presso Dynamo Camp a San Marcello Piteglio (PT, Toscana) e, grazie alla proposta dei Dynamo Programs, in strutture ospedaliere, associazioni di patologia e case famiglia nelle principali città del territorio nazionale.<br><br>

                                    La mission di Dynamo Camp è offrire a questi bambini e ragazzi l’opportunità di tornare ad essere “semplicemente bambini” e alle loro famiglie di vivere una vacanza serena e stringere rapporti con altre famiglie che condividono le stesse esperienze. Nella consapevolezza che la diagnosi di una malattia non colpisce solo il bambino malato ma tutta la sua famiglia, infatti, durante la loro partecipazione ai programmi di Dynamo Camp, i bambini e ragazzi con patologie sono coinvolti in tutta una serie di attività ed esperienze creative, espressive, divertenti ed emozionanti. Tutte le attività sono strutturate secondo il modello della Terapia Ricreativa Dynamo, che ha come obiettivi lo svago e il divertimento, ma anche e soprattutto essere di stimolo alle capacità dei bambini e di rinnovare la fiducia in sé stessi e la speranza.<br><br>

                                    Radio Dynamo, tra le tante attività di Terapia Ricreativa, rappresenta una delle esperienze più significative in campo espressivo-creativo che riscontra sempre grande successo soprattutto tra i ragazzi ospiti.
                                    L’obiettivo principale di questa attività è offrire un ambiente terapeutico e creativo dove i bambini e i ragazzi con patologie possono trovare un'opportunità unica di esprimersi liberamente attraverso la radio. Oltre a questo obiettivo fondamentale, il progetto mira a sviluppare le capacità creative dei partecipanti, a favorire la loro autostima e fiducia in sé stessi, e a creare un senso di appartenenza e connessione con gli altri ospiti e con la comunità più ampia.<br><br>

                                    Nello specifico, questa attività offre ai bambini e ai ragazzi la possibilità di esprimersi attraverso la realizzazione di piccoli programmi radiofonici che vengono messi in onda su <strong><a class="text-white" href="https://www.radiodynamo.it/" target="_blank">www.radiodynamo.it<a></strong>, una vera e propria web radio. I bambini e ragazzi esprimono le proprie emozioni e sperimentano le proprie capacità, cimentandosi nella progettazione e nella scrittura di programmi radiofonici su temi proposti dallo Staff, andando in onda live o registrando format che loro stessi hanno preparato<br><br>

                                    Nei laboratori di Radio Dynamo i partecipanti, guidati da professionisti del settore, hanno l'opportunità di esplorare il mondo dell'audio, dalla progettazione degli script alla registrazione dei programmi. Questi laboratori non si limitano solo al Camp di Limestre, ma si estendono anche ai programmi attivi su tutto il territorio nazionale, nei  City Camp, presso le associazioni e gli ospedali, garantendo così l'accessibilità del programma a un pubblico più ampio.<br><br>

                                    La partnership tra Dynamo Camp e Fondazione Comoli Ferrari è il primo passo verso una collaborazione che potrà consentire di consolidare l’attività nel tempo e garantirne un ulteriore sviluppo e crescita negli anni a venire così da poter offrire a sempre più bambini di prendere parte ad un’attività sempre più inclusiva e innovativa.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
    
            <?php /* <div id="oc-posts" class="owl-carousel posts-carousel carousel-widget posts-md oc-post-progetti" data-pagi="false" data-items-xs="1" data-items-sm="1" data-items-md="1" data-items-lg="1" data-loop="true" data-autoplay="9000">
    
                <?php $nws = $news->getHomePageNews();
                if (!empty($nws)) {
                    foreach ($nws as $n) {
                        $data_unix = strtotime($n['date_published']);
                        $img = (empty($n['image'])) ? UPLOADURL . "default_img/crop_img.jpg" : UPLOADURL . "news/" . $n['image'];
                ?>

                        <!-- Da sempre sul territorio -->
                        <div class="oc-item">
                            <div class="row mt-4 ms-5 me-1">
                                <h1 class="raleway p-0 fw-bold">Da sempre sul territorio</h1>
                            </div>
                            <div class="entry">
                                <div class="row">
                                    <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                                        <div class="entry-image">
                                            <div class="row mb-4">
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 px-3 px-lg-5 d-flex flex-column justify-content-center">
                                        <!-- <h4 class="ovo"></h4> -->
                                            <p class="text-white raleway">
                                            Siamo da sempre attenti al sociale, nonché motore di iniziative volte alla ricerca del bene comune, dedicate in particolare a persone, famiglie, comunità in difficoltà, all’ambiente scolastico, o all’assistenza e alla ricerca sanitaria, alle attività culturali.</p>
                                            <ul class="text-white ps-5 mb-0">
                                                <li>
                                                    Il sostegno a For Life ha permesso, tra l’altro, di attivare strutture ospedaliere in Africa, così come interventi a sostegno di popoli in difficoltà per turbolenze politiche.
                                                </li>
                                                <li>
                                                    Con Erg e altri partner abbiamo creato soluzioni fotovoltaiche in container per alimentare un ospedale in Malawi e una scuola in Madagascar, con un programma di formazione per maestranze e tecnici locali.
                                                </li>
                                                <li>
                                                    Per la scuola, gli interventi a sostegno degli studenti più meritevoli con le borse di studio per l’ITIS Omar, o per la realizzazione del laboratorio di meccatronica a Oleggio, o ancora per il supporto all’IIS Vallauri di Fossano per il laboratorio sulla mobilità sostenibile che ha portato alla creazione dell’eMobility Network, che riunisce 40 istituti superiori in tutta Italia
                                                </li>
                                                <li>
                                                    Le attività culturali hanno sostenuto il Teatro Coccia, numerose mostre al Castello Sforzesco di Novara, convegni ed eventi, nonché il restauro di opere d’arte e la pubblicazione di volumi di valore.
                                                </li>
                                                <li>
                                                    Il progetto Ambaradaut sostiene la realizzazione di un centro diurno per persone autistiche.
                                                </li>
                                            </ul>
                                            <!--<p class="text-white raleway mb-0" style="font-size:14px;"><br class="text-white">Per i collaboratori e i partner del Gruppo</b><br>
                                            Tutti gli oltre 1000 collaboratori e i partner del Gruppo Comoli Ferrari saranno coinvolti in attività di elevato valore sociale dedicati proprio alle famiglie che devono affrontare situazioni di particolare difficoltà o a sostegno di attività meritevoli che li vedono protagonisti.<br><br>
                                            Migliorare la qualità della vita nei luoghi di lavoro è un obiettivo che la Fondazione fa suo, attivandosi per tutto quanto concerne la creazione di un sistema relazionale di valore.<br>
                                            Oggi il Gruppo Comoli Ferrari opera in 8 regioni e progressivamente la Fondazione farà suoi e amplierà questo tipo di interventi e intensificherà la propria azione in questi territori.
                                            </p> -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Il Well Living e il  Social networking come vision -->
                        <div class="oc-item">
                            <div class="row mt-4 ms-5 me-1">
                                <h1 class="raleway p-0 fw-bold">Il Well Living e il  Social networking come vision</h1>
                            </div>
                            <div class="entry">
                                <div class="row">
                                    <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                                        <div class="entry-image">
                                            <div class="row mb-4">
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 px-3 px-lg-5 d-flex flex-column justify-content-center">
                                        <!-- <h4 class="ovo"></h4> -->
                                        <p class="text-white raleway mb-0" style="font-size:14px;">
                                            Il progetto Well Living è alla base dell’attività della Fondazione Comoli Ferrari per individuare aspettative e bisogni nonché le relative soluzioni per migliorare la qualità della vita di persone e comunità, in particolare quelle in difficoltà.<br> 
                                            Il lavoro della Fondazione è focalizzato sulla creazione di modelli sostenibili, di sviluppo di ecosistemi e di integrazione di tecnologie e competenze che creino un forte impatto positivo sulle persone nel quotidiano: nello studio, al lavoro, nel tempo libero, per prendersi cura di sé e degli altri.<br>
                                            Nella fase di avvio la Fondazione Comoli Ferrari ha previsto di attivare un progetto di grande impatto ogni anno in collaborazione con altre fondazioni enti e istituzioni.<br><br>

                                            Integrare competenze, esperienze e risorse, aprirsi a nuove opportunità e relazioni di valore è strategico nel nostro quotidiano come imprenditori e caratterizza quindi anche tutti i nostri interventi nei territori in cui operiamo, nel sociale e in particolare quelli della nostra Fondazione.<br>
                                            La collaborazione con altre fondazioni, enti, istituzioni e imprese è per noi sostanziale per moltiplicare la capacità operativa e velocizzare gli interventi e la realizzazione dei progetti.<br><br>

                                            La ricerca di modelli operativi più performanti, l’attenzione ad aspettative e comportamenti, l’accurata ricerca e analisi di dati, la trasformazione degli ambienti in luoghi carichi di esperienze positive e formative rappresenta il capitale di competenze che vogliamo condividere anche attraverso la Fondazione Comoli Ferrari. Abbiamo sempre molto da imparare ma contiamo su quasi un secolo di attenzioni e interventi a favore degli individui, in particolare i giovani, le persone in difficoltà e i nostri collaboratori, dell’ambiente e dei territori in cui operiamo.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Creazione di competenze -->
                        <div class="oc-item">
                            <div class="row mt-4 ms-5 me-1">
                                <h1 class="raleway p-0 fw-bold">Creazione di competenze</h1>
                            </div>
                            <div class="entry">
                                <div class="row">
                                    <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                                        <div class="entry-image">
                                            <div class="row mb-4">
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 px-3 px-lg-5 d-flex flex-column justify-content-center">
                                        <!-- <h4 class="ovo"></h4> -->
                                        <p class="text-white raleway mb-0">
                                        La creazione di competenze è un altro dei filoni di intervento che caratterizzeranno la Fondazione Comoli Ferrari. La collaborazione avviata da anni e la partnership con gli Osservatori al Politecnico di Milano, le collaborazioni con l’Università del Piemonte Orientale, e con numerosi altri centri ricerca e università, nonché numerosi docenti universitari, ci hanno permesso di definire uno specifico scenario.<br><br>

                                        La creazione di nuovi percorsi esperienziali, infatti conduce inevitabilmente alla ricerca di nuove skill che permettano di rispondere più efficacemente a nuovi bisogni.<br>
                                        A questo scopo la nostra Fondazione creerà eventi e percorsi di empowerment in ottica cross funzionale per attività specifiche, avvalendosi anche della piattaforma di e_learning messa a disposizione gratuitamente da Comoli Ferrari per progetti di formazione di base e avanzata.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gruppi di studio e convegni -->
                        <div class="oc-item">
                            <div class="row mt-4 ms-5 me-1">
                                <h1 class="raleway p-0 fw-bold">Gruppi di studio e convegni</h1>
                            </div>
                            <div class="entry">
                                <div class="row">
                                    <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                                        <div class="entry-image">
                                            <div class="row mb-4">
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 px-3 px-lg-5 d-flex flex-column justify-content-center">
                                        <!-- <h4 class="ovo"></h4> -->
                                        <p class="text-white raleway mb-0">
                                        <b class="text-white">1.	Il Forum del Futuro Quotidiano</b><br><br>
                                        FFQ nasce nel 2020 per studiare l’impatto della digitalizzazione sull’economia, sul lavoro, sugli ambienti, sulla vita di tutti i giorni.<br><br>
                                        Nel corso di tre edizioni ha raccolto il contributo intellettuale di più di 100 esperti di vari settori che hanno affiancato competenze tecnologiche a approccio umanistico, delineando scenari evolutivi.<br>
                                        La Fondazione supporterà il Forum del Futuro Quotidiano nella creazione di gruppi di studio e di ricerca sulle tematiche più attuali che vedono la tecnologia al servizio dell’individuo. 
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Il nido che vorrei -->
                        <div class="oc-item">
                            <div class="row mt-4 ms-5 me-1">
                                <h1 class="raleway p-0 fw-bold">Il nido che vorrei.</h1>
                            </div>
                            <div class="entry">
                                <div class="row">
                                    <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                                        <div class="entry-image">
                                            <div class="row mb-4">
                                                <div class="col-6">
                                                    <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/1.jpg" alt="">
                                                </div>
                                                <div class="col-6">
                                                    <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/2.jpg" alt="">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="square-container-text text-end d-flex align-items-end p-2 p-md-4">
                                                        <p class="text-white m-0 raleway"></p>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <img class="rounded-0" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/3.jpg" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 px-3 px-lg-5 d-flex flex-column justify-content-center">
                                        <?php /* <div class="entry-title title-xs nott">
                                            <h3><a href="<?= SITEURL ?>it/News/<?= $n['slug'] ?>"><?= $n['title'] ?></a></h3>
                                        </div>
                                        <ul class="entry-meta clearfix">
                                            <li><?= date('d', $data_unix) ?> <?= date('F', $data_unix) ?> <?= date('Y', $data_unix) ?></li>
                                        </ul>
                                        <div class="entry-content mt-0">
                                            <p><?= cleanOut($n['abstract']) ?></p>
                                        </div>
                                        <!-- <h3 class="ovo">“Il nido che vorrei”
                                        Consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud.</h3> -->
                                        <p class="text-white raleway">È il primo intervento concreto che la Fondazione fa proprio, una iniziativa avviata da Comoli Ferrari in collaborazione con l’Amministrazione Comunale di Novara per la riqualificazione di un asilo nido cittadino.<br>
                                        La metodologia operativa proposta prevede, prima delle analisi tecniche, una ricerca su tutti gli stakeholder dell’asilo per comprenderne i bisogni, le aspettative, i comportamenti, per potere poi progettare la struttura ideale.<br>
                                        La ricerca, condotta da operatori specializzati, coinvolge le famiglie dei bimbi, educatori, personale tecnico e amministrativo, dirigenti e funzionari comunali che parteciperanno a survey, focus group, interviste personali, da cui verranno importanti elementi progettuali. Il risultato è una mappa dei bisogni e delle aree di intervento strutturata su 4 percorsi che, Spazio, Servizi, Organizzazione, Comunicazione che caricano l’ambiente di esperienze trasformandolo in luogo.<br>
                                        L’obiettivo allora è sviluppare un progetto modulare con un adeguato livello di personalizzazione che permetterà di replicare il luogo in altri asili nido, già in funzione o di nuova costruzione, ed estendere il modello ad altre strutture, per bimbi, per giovani, per anziani,  strutture, per renderle più sostenibili sul piano energetico, più funzionali e monitorabili, e dotarle di un livello di servizi che impiegano al meglio le tecnologie digitali.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                <?php }
                } ?>
            </div> */ ?>
        </div>
    </div>

</div>

<!-- versione mobile -->
<?php /* <div class="container-fluid pt-5 d-md-none">
    <div id="oc-posts mob" class="owl-carousel posts-carousel carousel-widget posts-md" data-pagi="false" data-items-xs="1" data-items-sm="1" data-items-md="1" data-items-lg="1" data-loop="true" data-autoplay="5000">
        <div class="oc-item">
            <div class="entry">
                <div class="row d-flex justify-content-center">
                    <div class="col-9 col-lg-7">
                        <div class="d-flex justify-content-center justify-content-md-start">
                            <h4 class="me-4 ovo color-text-blue">Comoli Ferrari<br>e il territorio:<br>una relazione<br>di valore<br>dal 1929</h4>
                            <p class="w-25 ovo">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 data-1929">
                            <div class="container">
                                <div class="row p-5 d-flex justify-content-end">
                                    <div class="col-12 col-lg-7">
                                        <img class="mb-4" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img-1.png" alt="img">
                                        <p class="raleway">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="oc-item">
            <div class="entry">
                <div class="row d-flex justify-content-center">
                    <div class="col-9 col-lg-7">
                        <div class="d-flex justify-content-center justify-content-md-start">
                            <h4 class="me-4 ovo color-text-blue">Comoli Ferrari<br>e il territorio:<br>una relazione<br>di valore<br>dal 1929</h4>
                            <p class="w-25 ovo">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 data-1935">
                            <div class="container pt-5">
                                <div class="row p-5 d-flex justify-content-start">
                                    <div class="col-12 pt-5">
                                        <img class="mb-4" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img-2.png" alt="img">
                                        <p class="raleway">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- versione desktop -->
<div class="container-fluid pt-5 d-none d-md-block">
    <div id="oc-posts" class="owl-carousel posts-carousel carousel-widget posts-md nd-carousel" data-pagi="true" data-items-xs="1" data-items-sm="1" data-items-md="1" data-items-lg="1" data-loop="true" data-autoplay="6000">
        
        <div class="oc-item">
            <div class="entry">
                <div class="row d-flex justify-content-center">
                    <div class="col-9 col-lg-7">
                        <div class="d-flex justify-content-center justify-content-md-start">
                            <h4 class="me-4 ovo color-text-blue">Comoli Ferrari<br>e il territorio:<br>una relazione<br>di valore<br>dal 1929</h4>
                            <p class="w-25 ovo">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 data-1929">
                            <div class="container">
                                <div class="row p-5 d-flex justify-content-end">
                                    <div class="col-12 col-lg-7">
                                        <img class="mb-4" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img-1.png" alt="img">
                                        <p class="raleway">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 data-1935">
                            <div class="container pt-5">
                                <div class="row p-5 d-flex justify-content-start">
                                    <div class="col-12 pt-5">
                                        <img class="mb-4" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img-2.png" alt="img">
                                        <p class="raleway">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="oc-item">
            <div class="entry">
                <div class="row d-flex justify-content-center">
                    <div class="col-9 col-lg-7">
                        <div class="d-flex justify-content-center justify-content-md-start">
                            <h4 class="me-4 ovo color-text-blue">Comoli Ferrari<br>e il territorio:<br>una relazione<br>di valore<br>dal 1929</h4>
                            <p class="w-25 ovo">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 data-1929">
                            <div class="container">
                                <div class="row p-5 d-flex justify-content-end">
                                    <div class="col-12 col-lg-7">
                                        <img class="mb-4" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img-1.png" alt="img">
                                        <p class="raleway">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 data-1935">
                            <div class="container pt-5">
                                <div class="row p-5 d-flex justify-content-start">
                                    <div class="col-12 pt-5">
                                        <img class="mb-4" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img-2.png" alt="img">
                                        <p class="raleway">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div> */ ?>

<!-- JavaScript -->


<script>
$(document).ready(function(){
    $("#oc-posts").owlCarousel({
        items: 1,
        loop: true,
        autoplay: true,
        autoplayTimeout: 5000,
        nav: true, // Abilita le frecce
        dots: true,
        navText: ["<i class='icon-angle-left'></i>", "<i class='icon-angle-right'></i>"]
    });
});
</script>


<?php /* <div class="container pt-5 mb-5">
    
    <div class="row p-5 pt-0 position-relative">
        <div class="col-md-12 col-sm-12 col-lg-12">

            <!-- Contenitore esterno per le date -->
            <div id="date-container" class="date-container">
                <div class="date-background date-1929">1929</div>
                <div class="date-background date-1935">1935</div>
            </div>
    
            <div id="oc-posts" class="owl-carousel posts-carousel carousel-widget posts-md" data-pagi="false" data-items-xs="1" data-items-sm="1" data-items-md="1" data-items-lg="1" data-loop="true" data-autoplay="8000">

                <div class="oc-item position-relative">
                    <div class="entry">
                        <div class="d-flex mb-5 py-4">
                            <h4 class="text-dark me-4">Comoli Ferrari<br>e il territorio:<br>una relazione<br>di valore<br>dal 1929</h4>
                            <p class="w-25">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip.</p>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <div class="entry-image"> 
                                    <img class="mb-4" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img-1.png" alt="img">
                                    <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl.</p>
                                </div>
                            </div>
                            <div class="col-8 p-5 d-flex flex-column justify-content-center">
                                <img class="mb-4" src="https://www.fondazionecomoliferrari.it/theme/canvas-6.6.4/images/new/img-2.png" alt="img">
                                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie consequat, vel illum.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div> */ ?>




<script>

</script>


<script>
    jQuery(document).ready(function($) {

        $('#rev_slider').show().revolution({

            sliderLayout: 'auto',
            navigation: {
                arrows: {
                    enable: true,
                    style: 'hesperiden',
                    hide_onleave: false
                },
                bullets: {
                    enable: true,
                    style: 'hesperiden',
                    hide_onleave: false,
                    h_align: 'center',
                    v_align: 'bottom',
                    h_offset: 0,
                    v_offset: 20,
                    space: 5
                }
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {

// Territorio Modal
document.getElementById('territorio').addEventListener('click', function(event) {
    event.preventDefault();
    var modal = document.getElementById('videoModalTerritorio');
    var video = document.getElementById('videoTerritorio');
    video.src = "https://www.youtube.com/embed/-PqGhM5MgKQ";
    modal.style.display = "block";
});

// Individuo Modal
document.getElementById('individuo').addEventListener('click', function(event) {
    event.preventDefault();
    var modal = document.getElementById('videoModalIndividuo');
    var video = document.getElementById('videoIndividuo');
    video.src = "https://www.youtube.com/embed/Zcxm0v5xAvE?si=tM8-e_yBdQ-WL46p";
    modal.style.display = "block";
});

// Progetti Modal
document.getElementById('progetti2').addEventListener('click', function(event) {
    event.preventDefault();
    var modal = document.getElementById('videoModalProgetti');
    var video = document.getElementById('videoProgetti');
    video.src = "https://www.youtube.com/embed/iTnMTgepIfg?si=fJYS8-nrbjvTe5ts";
    modal.style.display = "block";
});

// video dynamo
document.getElementById('video').addEventListener('click', function(event) {
    event.preventDefault();
    var modal = document.getElementById('videoModalProgetti');
    var video = document.getElementById('videoProgetti');
    video.src = "https://www.youtube.com/embed/x8kn8m7sQS0?si=vuwCj9htvOqSQrlL";
    modal.style.display = "block";
});

// video2 dynamo
document.getElementById('video2').addEventListener('click', function(event) {
    event.preventDefault();
    var modal = document.getElementById('videoModalProgetti');
    var video = document.getElementById('videoProgetti');
    video.src = "https://www.youtube.com/embed/ZChCVFGQ1dQ?si=P_fBBPd-eRMBAUhr";
    modal.style.display = "block";
});

// video3 xfuture
document.getElementById('video3').addEventListener('click', function(event) {
    event.preventDefault();
    var modal = document.getElementById('videoModalProgetti');
    var video = document.getElementById('videoProgetti');
    video.src = "https://www.youtube.com/embed/ikDiuvXtnOk";
    modal.style.display = "block";
});

// Funzione di chiusura per tutti i modali
document.querySelectorAll('.close').forEach(function(closeBtn) {
    closeBtn.addEventListener('click', function() {
        var modal = this.closest('.modal');
        modal.style.display = "none";
        modal.querySelector('iframe').src = "";  // Ferma il video
    });
});

// Chiudi il modal cliccando fuori dal contenuto
window.addEventListener('click', function(event) {
    var modals = document.querySelectorAll('.modal');
    modals.forEach(function(modal) {
        if (event.target == modal) {
            modal.style.display = "none";
            modal.querySelector('iframe').src = "";  // Ferma il video
        }
    });
});
});

</script>

<?php /* <?php
include_once(APP . "lib/news.class.php");
$news = new News();
?>
<div class="container topmargin-sm cleafix">
    <div class='row'>
        <div class="col-md-12 col-sm-12 col-lg-12">
            <h2><strong>News</strong></h2>

            <div id="oc-posts" class="owl-carousel posts-carousel carousel-widget posts-md" data-pagi="false" data-items-xs="1" data-items-sm="2" data-items-md="3" data-items-lg="4" data-loop="true" data-autoplay="3000">

                <?php $nws = $news->getHomePageNews();
                if (!empty($nws)) {
                    foreach ($nws as $n) {
                        $data_unix = strtotime($n['date_published']);
                        $img = (empty($n['image'])) ? UPLOADURL . "default_img/crop_img.jpg" : UPLOADURL . "news/" . $n['image'];
                ?>
                        <div class="oc-item">
                            <div class="entry">
                                <div class="entry-image">
                                    <a href="<?= SITEURL ?>it/News/<?= $n['slug'] ?>" data-lightbox="image"><img class="image_fade" src="<?= $img ?>" alt=""></a>
                                </div>
                                <div class="entry-title title-xs nott">
                                    <h3><a href="<?= SITEURL ?>it/News/<?= $n['slug'] ?>"><?= $n['title'] ?></a></h3>
                                </div>
                                <ul class="entry-meta clearfix">
                                    <li><?= date('d', $data_unix) ?> <?= date('F', $data_unix) ?> <?= date('Y', $data_unix) ?></li>
                                </ul>
                                <div class="entry-content mt-0">
                                    <p><?= cleanOut($n['abstract']) ?></p>
                                </div>
                            </div>
                        </div>
                <?php }
                } ?>
            </div>
        </div>

    </div>

    <div class="clear"></div>

    <div class="divider"><i class="icon-circle"></i></div>

    <h3 class="center">Scegli i servizi Premium</h3>
    <div class="row">
        <div class="col-md-4">
            <div class="feature-box fbox-center fbox-effect">
                <div class="fbox-icon">
                    <a href="#"><i class="icon-screen i-alt"></i></a>
                </div>
                <h3>Ricerche</h3>
                <p>Curabitur nec facilisis mauris. Suspendisse vel sodales ante.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box fbox-center fbox-dark fbox-effect">
                <div class="fbox-icon">
                    <a href="#"><i class="icon-eye i-alt"></i></a>
                </div>
                <h3>Banche dati</h3>
                <p>Curabitur nec facilisis mauris. Suspendisse vel sodales ante.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box fbox-center fbox-light fbox-effect">
                <div class="fbox-icon">
                    <a href="#"><i class="icon-beaker i-alt"></i></a>
                </div>
                <h3>Formazione</h3>
                <p>Curabitur nec facilisis mauris. Suspendisse vel sodales ante.</p>
            </div>
        </div>
    </div>
    <div class="clear"></div> */ ?>

</div>