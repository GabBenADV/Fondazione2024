<?php if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

global $db, $core;
?>

<a href="javascript:void(0);" class='fb_share'>Facebook</a>
<a href="javascript:void(0);" class='lk_share'>Linkedin</a>
<a href="javascript:void(0);" class='tw_share'>Twitter</a>
<a href="javascript:void(0);" class='in_share'>Instagram</a>

<script>

    $(document).ready(function() {
        var url = encodeURIComponent('<?= $core->site_url . substr($_SERVER['REQUEST_URI'],1) ?>');
        var hashtag = ['fuoriceilsole', 'boh', 'nonso'];
        var related = ['io'];
    
        $(document).on('click', '.fb_share', function(){
            window.open("https://www.facebook.com/sharer/sharer.php?u=" + url);
        });
        $(document).on('click', '.lk_share', function(){
            window.open("https://www.linkedin.com/shareArticle?mini=true&url=" + url);
        });
        $(document).on('click', '.tw_share', function(){
            window.open("https://twitter.com/share?&prop&url=" + url + "&hashtags=" + hashtag.join(',') + "&via=" + related.join(','));
        });
        $(document).on('click', '.in_share', function(){
        });
    });

</script>