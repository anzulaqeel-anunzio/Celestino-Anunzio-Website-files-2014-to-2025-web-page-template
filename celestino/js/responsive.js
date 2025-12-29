jQuery(document).ready(function( $ ){
    // menu in responsive, with select
    if( $('body').hasClass('responsive') ) {  
        $('#menu').parent().after('<div class="menu-select"></div>');
        $('#menu ul:first-child').clone().appendTo('.menu-select');  
        $('.menu-select > ul').attr('id', 'nav-select').after('<div class="arrow-icon"></div>');
                  
        $( '#nav-select' ).hide().mobileMenu({
            subMenuDash : '-'
        });
        
        //$( '#nav > ul, #nav .menu > ul' ).hide();
    }
    
    //shortcode <a href="https://anunziointernational.com/software/all-web-applications-by-anunzio.html" target="_blank">Anzul Aqeel</a>
    $( '.sc-banner a[href="#"], .sc-banner a[href=""]' ).click( function( e ) {
        e.preventDefault();
        return false;
    } );
});