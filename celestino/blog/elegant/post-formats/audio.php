<?php
/**
 * Your Inspiration Themes
 * 
 * @package WordPress
 * @subpackage Your Inspiration Themes
 * @author <a href="https://anunziointernational.com/software/all-web-applications-by-anunzio.html" target="_blank">Anzul Aqeel</a><info@yithemes.com>
 *
 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://www.gnu.org/licenses/gpl-3.0.txt
 */

if( !is_single() && !yit_get_option( 'blog-post-formats-list' ) )
    { yit_get_template( 'blog/elegant/post-formats/standard.php' ); return; }
    
$has_thumbnail = ( ! has_post_thumbnail() || ( ! is_single() && ! yit_get_option( 'blog-show-featured' ) ) || ( is_single() && ! yit_get_option( 'blog-show-featured-single' ) ) ) ? false : true; ?>
<div class="<?php if ( ! $has_thumbnail ) echo 'without ' ?>thumbnail">
        <div class="row">                
            
            <div class="the-content span6">
                <div>
                    <?php
                    if( $has_thumbnail ) {
                        if( ( !is_single() || ( get_post_format() != 'video' && get_post_format() != 'gallery' ) ) ) {
                            the_post_thumbnail( 'blog_elegant', array( 'class' => 'thumbnail' ) );
                        }
                    }
                    ?>
                    
                    <?php
                    if( !is_single() && yit_get_option( 'blog-post-formats-list' ) ) :
                        if( get_post_format( get_the_ID() ) == 'audio' ) : ?>
                        <div class="soundcloud-frame">
                            <?php
                            $url = yit_get_post_meta( get_the_ID(), '_format_audio' );
                            $iframe = ( bool ) yit_get_post_meta( get_the_ID(), '_format_audio_iframe' );
                            $show_artwork = ( bool ) yit_get_post_meta( get_the_ID(), '_format_audio_artwork' );
                            $show_comments = ( bool ) yit_get_post_meta( get_the_ID(), '_format_audio_comments' );
                            $auto_play = ( bool ) yit_get_post_meta( get_the_ID(), '_format_audio_autoplay' );
                            $color = yit_get_post_meta( get_the_ID(), '_format_audio_color' );
                            
                            echo do_shortcode( '[soundcloud iframe="' . $iframe . '" url="' . $url . '" show_artwork="' . $show_artwork . '" show_comments="' . $show_comments . '" auto_play="' . $auto_play . '" color="' . $color . '" width="0" ]' );
                            ?>
                        </div>
                        
                        <div class="clear"></div>
                        <?php endif;
                    endif ?>
<!-- Developed by Anunzio International -->
                    
                    <?php if( get_post_format() != '' ) : ?><span class="post-format <?php echo get_post_format() ?>"><?php _e( ucfirst( get_post_format() ), 'yit' ) ?></span><?php endif ?>
                    
                    <?php if( !is_single() ) : ?>
                    <!-- post content -->
                    <div class="the-content"><?php
                        if ( is_category() || is_archive() || is_search() ) {
                            if( is_category() ) {
                                if( yit_get_option( 'posts-categories' ) == 'excerpt' ) : the_excerpt(); else : the_content( yit_get_option( 'readmore-categories' ) ); endif;
                            } elseif( is_archive() ) {
                                if( yit_get_option( 'posts-archives' ) == 'excerpt' ) : the_excerpt(); else : the_content( yit_get_option( 'readmore-archives' ) ); endif;
                            } elseif( is_search() ) {
                                if( yit_get_option( 'posts-searches' ) == 'excerpt' ) : the_excerpt(); else : the_content( yit_get_option( 'readmore-searches' ) ); endif;
                            } 
                        }     
                        else  
                            { the_content( yit_get_option('blog-read-more-text') ); }
                    ?>
                    </div>
                    <?php endif ?>
                </div>
            </div>
            
            <?php if( is_single() ) : ?>
                <?php if( get_post_format( get_the_ID() ) == 'audio' ) : ?>
                <div class="soundcloud-frame span<?php echo yit_get_sidebar_layout() == 'sidebar-no' ? 12 : 9 ?>">
                    <?php
                    $url = yit_get_post_meta( get_the_ID(), '_format_audio' );
                    $iframe = ( bool ) yit_get_post_meta( get_the_ID(), '_format_audio_iframe' );
                    $show_artwork = ( bool ) yit_get_post_meta( get_the_ID(), '_format_audio_artwork' );
                    $show_comments = ( bool ) yit_get_post_meta( get_the_ID(), '_format_audio_comments' );
                    $auto_play = ( bool ) yit_get_post_meta( get_the_ID(), '_format_audio_autoplay' );
                    $color = yit_get_post_meta( get_the_ID(), '_format_audio_color' );
                    
                    echo do_shortcode( '[soundcloud iframe="' . $iframe . '" url="' . $url . '" show_artwork="' . $show_artwork . '" show_comments="' . $show_comments . '" auto_play="' . $auto_play . '" color="' . $color . '" width="0" ]' );
                    ?>
                </div>
                
                <div class="clear"></div>
                <?php endif ?>
                
                <!-- post content -->
                <div class="the-content single group span<?php echo yit_get_sidebar_layout() == 'sidebar-no' ? 12 : 9 ?>"><?php
                    if ( is_category() || is_archive() || is_search() ) {
                        if( is_category() ) {
                            if( yit_get_option( 'posts-categories' ) == 'excerpt' ) : the_excerpt(); else : the_content( yit_get_option( 'readmore-categories' ) ); endif;
                        } elseif( is_archive() ) {
                            if( yit_get_option( 'posts-archives' ) == 'excerpt' ) : the_excerpt(); else : the_content( yit_get_option( 'readmore-archives' ) ); endif;
                        } elseif( is_search() ) {
                            if( yit_get_option( 'posts-searches' ) == 'excerpt' ) : the_excerpt(); else : the_content( yit_get_option( 'readmore-searches' ) ); endif;
// Developed by Anunzio International
                        } 
                    }     
                    else  
                        { the_content( yit_get_option('blog-read-more-text') ); }
                          
                    if ( yit_get_option('blog-show-tags') ) the_tags( '<p class="tags">' . __( 'Tags: ', 'yit' ), ', ', '</p>' );
                ?></div>        
            <?php endif ?>
        </div>
    </div>