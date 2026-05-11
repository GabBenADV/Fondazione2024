<?php
if (!defined('_VALID_PHP'))
    die('Direct access to this location is not allowed.');

function getCommentsScript($page_id)
{
    global $db, $core;

    $comments = getValues("*, c.created as creato, c.id as com_id", "cnt_comments c JOIN fe_users u ON u.id=c.fk_user_id", "fk_page_id='$page_id' ORDER BY c.created ASC");
?>
    <div class="container topmargin-sm">

        <div class="postcontent nobottommargin ">
            <div id="comments">

                <?php
                if (!empty($comments)) {
                    // PAGING
                    require_once(THEMEDIR . 'composer/ThemePaginator.class.php');
                    $pager = new ThemePaginator();
                    $counter = count($comments);
                    $already_read = getIndexedArray(getValues("fk_comment_id", "cnt_comments_viewed", "fk_user_id='{$_SESSION['member']['uid']}'"), null, 'fk_comment_id');
                    if (!isset($_GET['pg']))

                        foreach ($comments as $key => $value) {
                            if (!in_array($value['com_id'], $already_read)) {
                                $_GET['pg'] = intval(($key) / $core->frontend_perpage) + 1;
                                break;
                            }
                        }
                    $pager->items_total = $counter;
                    $pager->mid_range = 5;
                    $pager->paginate();

                    if ($counter == 0)
                        $pager->limit = null;

                    $comments = array_slice($comments, $pager->limit[0], $pager->limit[1]);

                ?>

                    <h3 id="comments-title"><span><?= $counter ?></span> Comments</h3>
                    <ol class="commentlist clearfix">
                        <?php foreach ($comments as $c) {
                            if (!in_array($c['com_id'], $already_read))
                                $db->insert("cnt_comments_viewed", array('fk_comment_id' => $c['com_id'], 'fk_user_id' => $_SESSION['member']['uid'], 'viewed' => 'NOW()'));
                        ?>
                            <li class="comment even thread-even depth-1" id="li-comment-1">

                                <div id="comment-1" class="comment-wrap clearfix">

                                    <div class="comment-meta">
                                        <div class="comment-author vcard">
                                            <span class="comment-avatar clearfix">
                                                <img alt='' src='<?= THEMEURL ?>images/new/ava_DEFAULT.png' class='avatar avatar-60 photo avatar-default' height='60' width='60' /></span>
                                        </div>
                                    </div>

                                    <div class="comment-content clearfix">
                                        <div class="comment-author"><?= $c['fname'] . " " . $c['lname'] ?><span style="display:inline"> <?= $c['role'] ?></span><span><a href="#" title="Permalink to this comment"><?= convertDate($c['creato'], true, "m/d/Y \a\\t H:i:s") ?></a></span></div>
                                        <p><?= $c['comment'] ?></p>
                                        <?php if (!in_array($c['com_id'], $already_read)) { ?>
                                            <a class='comment-reply-link' href='#'><i class="icon-eye"></i></a>
                                        <?php } ?>
                                    </div>

                                </div>

                            </li>
                        <?php } ?>
                    </ol>
                    <?php if ($pager->items_total > $core->frontend_perpage) {
                    ?>
                        <div class="row">
                            <ul class="pagination pagination-xs pull-right ms-3">
                                <?= $pager->display_pages() ?>
                            </ul>
                        </div>

                <?php
                    }
                } ?>

                <div id="respond" class="clearfix bottommargin-sm">

                    <h3 class="bottommargin-xs">Leave a <span>Comment</span></h3>
                    <div id='insert_response'></div>
                    <form class="clearfix" action="#" id="commentform">

                        <div class="col_full">
                            <textarea name="comment" id='comment' cols="58" rows="3" tabindex="4" class="sm-form-control"></textarea>
                        </div>

                        <div class="col_full nobottommargin">
                            <button name="submit" type="submit" id="submit-button" tabindex="5" value="Submit" class="button button-3d nomargin">Submit Comment</button>
                        </div>

                    </form>

                </div><!-- #respond end -->

                <script>
                    $(function() {

                        $("#commentform").submit(function(e) {
                            e.preventDefault();
                            $("#submit-button").attr("disabled", true);

                            var form_data = new FormData();
                            form_data.append('req', 'feusers');
                            form_data.append('action', 'addComment');
                            form_data.append('args[]', true);
                            form_data.append('comment', $('#comment').val());
                            form_data.append('fk_page_id', '<?= $page_id ?>');
                            if ($('#comment').val() != '') {
                                $.ajax({
                                    type: 'post',
                                    url: "<?= $core->site_url ?>ajax/dispatcher.ajax.php",
                                    data: form_data,
                                    processData: false,
                                    contentType: false,
                                    dataType: 'json',
                                    success: function(data) {

                                        if (data.result) {
                                            $("#insert_response").html("<div class='alert px-2 py-2 fade show alert-success' role='alert'><?= getLabel("_COMMENTS_ADD_SUCCESS") ?></div>");
                                            setTimeout(function() {
                                                location.reload();
                                            }, 2000)
                                        } else {
                                            $("#submit-button").attr("disabled", false);

                                            $("#insert_response").html("<div class='px-2 py-2 alert fade show alert-danger' role='alert'><?= getLabel("_COMMENTS_ADD_ERROR") ?></div>");
                                        }
                                    }
                                });
                            } else {
                                $('#comment').css("border-color", "#FF0000");
                            }
                        });
                    });
                </script>

            </div>
        </div>
    </div>
<?php }
?>