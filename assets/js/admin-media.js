/* NØDiE admin: media picker + supporters repeater */
( function ( $ ) {
	'use strict';

	/* ---- Single image ---- */
	$( document ).on( 'click', '.nodie-img-select', function ( e ) {
		e.preventDefault();
		var $wrap = $( this ).closest( '.nodie-img-field' );
		var frame = wp.media( { title: '画像を選択', multiple: false, library: { type: 'image' } } );
		frame.on( 'select', function () {
			var att = frame.state().get( 'selection' ).first().toJSON();
			var url = att.sizes && att.sizes.medium ? att.sizes.medium.url : att.url;
			$wrap.find( '.nodie-img-id' ).val( att.id );
			$wrap.find( '.nodie-img-preview' ).html( '<img src="' + url + '" style="max-width:160px;height:auto;border-radius:8px;border:1px solid #ddd;" />' );
		} );
		frame.open();
	} );

	$( document ).on( 'click', '.nodie-img-remove', function ( e ) {
		e.preventDefault();
		var $wrap = $( this ).closest( '.nodie-img-field' );
		$wrap.find( '.nodie-img-id' ).val( '' );
		$wrap.find( '.nodie-img-preview' ).empty();
	} );

	/* ---- Gallery (multi) ---- */
	$( document ).on( 'click', '.nodie-gallery-select', function ( e ) {
		e.preventDefault();
		var $wrap = $( this ).closest( '.nodie-gallery-field' );
		var frame = wp.media( { title: '画像を選択', multiple: 'add', library: { type: 'image' } } );
		frame.on( 'select', function () {
			var existing = $wrap.find( '.nodie-gallery-ids' ).val();
			var ids = existing ? existing.split( ',' ).filter( Boolean ) : [];
			var html = '';
			$wrap.find( '.nodie-gallery-preview' ).find( 'img' ).each( function () { html += this.outerHTML; } );
			frame.state().get( 'selection' ).each( function ( att ) {
				att = att.toJSON();
				ids.push( String( att.id ) );
				var url = att.sizes && att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url;
				html += '<img src="' + url + '" style="width:72px;height:72px;object-fit:cover;border-radius:6px;border:1px solid #ddd;" />';
			} );
			$wrap.find( '.nodie-gallery-ids' ).val( ids.join( ',' ) );
			$wrap.find( '.nodie-gallery-preview' ).html( html );
		} );
		frame.open();
	} );

	$( document ).on( 'click', '.nodie-gallery-clear', function ( e ) {
		e.preventDefault();
		var $wrap = $( this ).closest( '.nodie-gallery-field' );
		$wrap.find( '.nodie-gallery-ids' ).val( '' );
		$wrap.find( '.nodie-gallery-preview' ).empty();
	} );

	/* ---- Supporters repeater ---- */
	$( '#nodie-sup-add' ).on( 'click', function ( e ) {
		e.preventDefault();
		var tpl = $( '#nodie-sup-tpl' ).html();
		var idx = $( '#nodie-sup-rows .nodie-sup-row' ).length;
		// Use a unique index based on current time to avoid collisions.
		var uid = idx + '_' + new Date().getTime();
		$( '#nodie-sup-rows' ).append( tpl.replace( /__INDEX__/g, uid ) );
	} );

	$( document ).on( 'click', '.nodie-sup-remove', function ( e ) {
		e.preventDefault();
		$( this ).closest( '.nodie-sup-row' ).remove();
	} );

	$( document ).on( 'click', '.nodie-sup-select', function ( e ) {
		e.preventDefault();
		var $row = $( this ).closest( '.nodie-sup-row' );
		var frame = wp.media( { title: '写真を選択', multiple: false, library: { type: 'image' } } );
		frame.on( 'select', function () {
			var att = frame.state().get( 'selection' ).first().toJSON();
			var url = att.sizes && att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url;
			$row.find( '.nodie-sup-photo' ).val( att.id );
			$row.find( '.nodie-sup-img' ).html( '<img src="' + url + '" style="width:54px;height:54px;border-radius:50%;object-fit:cover;" />' );
		} );
		frame.open();
	} );

} )( jQuery );
