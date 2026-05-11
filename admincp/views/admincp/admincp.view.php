<?php
/**
 * AdminCP View
 */

if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

require_once(ADMINVIEWSPATH . 'admincp/functions.view.php');
require_once(ADMINVIEWSPATH . 'admincp/scripts.view.php');
require_once(ADMINVIEWSPATH . 'chart-functions/chart_functions.php');
?>
<div id="main-title">
    <div class="row">
        <div class="col-md-12">
            <?php if(isset($admincp->do)) { ?>
                <h2><?= $admincp->title ?></h2>
            <?php }
            else { ?>
                <h2><?= "Benvenuto {$user->name}" ?></h2>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js" integrity="sha512-ElRFoEQdI5Ht6kZvyzXhYG9NqjtkmlkfYk0wr6wHxU9JEHakS7UJZNeml5ALk+8IKlU6jDgMabC3vkumRokgJA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.js" integrity="sha512-d6nObkPJgV791iTGuBoVC9Aa2iecqzJRE0Jiqvk85BhLHAPhWqkuBiQb1xz2jvuHNqHLYoN3ymPfpiB1o+Zgpw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
                <br>
                <!-- <div class="row justify-content-center">
                    <div class="col-3 p-4">
                        <canvas id="myChartPolar" width="400" height="400"></canvas>
                        <br>       
                        <br>
                        <canvas id="myChartBar" width="400" height="400"></canvas>
                    </div>
                    <div class="col-3 p-4 offset-1">
                        <canvas id="myChartLine" width="400" height="400"></canvas>
                        <br>
                        <br>
                        <canvas id="myChartMix" width="400" height="400"></canvas>
                    </div>
                    <div class="col-3 p-4 offset-1">
                        <canvas id="myChartRadar" width="400" height="400"></canvas>
                        <br>
                        <br>
                        <canvas id="myChartDoughnut" width="400" height="400"></canvas>
                    </div>
                </div> -->
                <script>
                    const ctx = document.getElementById('myChartPolar').getContext('2d');
                    const ctx1 = document.getElementById('myChartBar').getContext('2d');
                    const ctx2 = document.getElementById('myChartLine').getContext('2d');
                    const ctx3 = document.getElementById('myChartMix').getContext('2d');
                    const ctx4 = document.getElementById('myChartRadar').getContext('2d');
                    const ctx5 = document.getElementById('myChartDoughnut').getContext('2d');
                    let labelsYears = ['2017','2018','2019','2020','2021','2022','2023'];
                    let dataPolar = [<?= getNewsByYear("2017")?>, <?= getNewsByYear("2018")?>, <?= getNewsByYear("2019")?>,<?= getNewsByYear("2020")?>,<?= getNewsByYear("2021")?>,<?= getNewsByYear("2022")?>,<?= getNewsByYear("2023")?>];
                    let dataBar = [<?=getEventsByYear('2017')?>, <?=getEventsByYear('2018')?>, <?=getEventsByYear('2019')?>, <?=getEventsByYear('2020')?>, <?=getEventsByYear('2021')?>, <?=getEventsByYear('2022')?>, <?=getEventsByYear('2023')?>];
                    let dataLine = [<?=getDownloadByYear('2017')?>, <?=getDownloadByYear('2018')?>, <?=getDownloadByYear('2019')?>, <?=getDownloadByYear('2020')?>, <?=getDownloadByYear('2021')?>, <?=getDownloadByYear('2022')?>, <?=getDownloadByYear('2023')?>];
                    let dataMixed = [<?=getLoginByYear('2017')?>, <?=getLoginByYear('2018')?>, <?=getLoginByYear('2019')?>, <?=getLoginByYear('2020')?>, <?=getLoginByYear('2021')?>, <?=getLoginByYear('2022')?>, <?=getLoginByYear('2023')?>];
                    let dataRadar = [<?=getFaqRatingByYear('2017')?>,<?=getFaqRatingByYear('2018')?>,<?=getFaqRatingByYear('2019')?>,<?=getFaqRatingByYear('2020')?>,<?=getFaqRatingByYear('2021')?>,<?=getFaqRatingByYear('2022')?>,<?=getFaqRatingByYear('2023')?>];
                    let colorsPolar = ['rgb(255, 99, 132)','rgb(54, 162, 235)','rgb(255, 205, 86)','rgb(124, 252, 0)','rgb(230, 230, 250)','rgb(48, 1, 28)','rgb(217,2,125)'];
                    let colorsBar = ['rgba(255, 99, 132, 0.2)','rgba(54, 162, 235, 0.2)','rgba(255, 206, 86, 0.2)','rgba(75, 192, 192, 0.2)','rgba(153, 102, 255, 0.2)','rgba(255, 159, 64, 0.2)'];
                    let colorsMixed = ['rgba(186,0,0,0.5)','rgb(186,0,0)'];
                    let borderColorsBar = ['rgba(255, 99, 132, 1)','rgba(54, 162, 235, 1)','rgba(255, 206, 86, 1)','rgba(75, 192, 192, 1)','rgba(153, 102, 255, 1)','rgba(255, 159, 64, 1)'];
                    let borderColorsMixed = ['rgb(83,0,0)'];
                    $.getScript("js/chart/chart.js", function() {
                        const myChart = createSimpleChart(labelsYears,"News",dataPolar,colorsPolar,[],ctx,"News","polarArea");
                        const myChartBar = createSimpleChart(labelsYears,"Events",dataBar,colorsBar,borderColorsBar,ctx1,"Events","bar");
                        const myChartLine = createSimpleChart(labelsYears,"Downloads",dataLine,['rgb(75, 192, 192)'],['rgb(75, 192, 192)'],ctx2,"Downloads","line");
                        const myChartMix = createMixedChart(labelsYears,"Login",dataMixed,colorsMixed,borderColorsMixed,ctx3,["bar","line"]);
                        const myChartRadar = createSimpleChart(labelsYears,"F.A.Q Rating",dataRadar,['rgba(255, 99, 32, 0.2)'],['rgb(255, 99, 132)'],ctx4,"F.A.Q Rating","radar");
                        const myChartDoughnut = createSimpleChart(['Italian','English'],"Labels by Lang",[<?=getLabelsByLang('it')?>,<?=getLabelsByLang('en')?>],['rgb(255,99,132)','rgb(54,162,235)'],[],ctx5,"Labels by Lang","doughnut");
                    });
                </script>
            <?php } ?>
        </div>
    </div>
</div>

<div id="msgshow"></div>
<?php if(isset($_SESSION['msg'])) { ?>
    <script type="text/javascript">
        $(document).ready(function() {
            var data = jQuery.parseJSON('<?= $_SESSION['msg'] ?>');
            switch(data.type){
                case 'alert-success':
                    icon='<i class="fa fa-check-circle"></i>';
                    break;
                case 'alert-danger':
                    icon='<i class="fa fa-exclamation"></i>';
                    break;
                case 'alert-warning':
                    icon='<i class="fa fa-exclamation-circle"></i>';
                    break;
            }
            var print= '<div class="alert ' + data.type + ' alert-dismissible fade show role="alert">' + icon + " " + data.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="<?= getLabel('_CLOSE') ?>"><span aria-hidden="true">&times;</span></button></div>';
            $('#msgshow').html(print);
            $("html, body").animate({scrollTop: 0}, 800);
        });
    </script>
    <?php
    unset($_SESSION['msg']);
}
?>

<div id="main-view">
    <div class="row">
        <div class="col-md-12">
            <?php
            if($admincp->do) {
                $auth = true;
                $control= "{$admincp->do}" . (!empty($admincp->module) ? "&module={$admincp->module}" : "");
                if(!$user->getAcl($control)) {
                    print $admincp->response('error', getLabel('_LO_NO_PERMISSION'), null, null, true);
                    $auth = false;
                }
                if($auth)
                    $admincp->dispatch();
            }
            else
                include(ADMINVIEWSPATH . 'main.php');
            ?>
        </div>
    </div>
</div>
