import { useRef } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

export default function ImagePicker( {
	imageId,
	imageUrl,
	onSelect,
	onRemove,
} ) {
	const frameRef = useRef( null );

	const openLibrary = () => {
		if ( ! window.wp || ! window.wp.media ) {
			return;
		}

		if ( ! frameRef.current ) {
			frameRef.current = window.wp.media( {
				title: __( 'Choose section image', 'university-theme' ),
				button: { text: __( 'Use this image', 'university-theme' ) },
				library: { type: 'image' },
				multiple: false,
			} );

			frameRef.current.on( 'select', () => {
				const attachment = frameRef.current
					.state()
					.get( 'selection' )
					.first()
					.toJSON();
				const preview =
					attachment.sizes?.thumbnail?.url || attachment.url;

				onSelect( { id: attachment.id, url: preview } );
			} );
		}

		frameRef.current.open();
	};

	return (
		<div className="pd-field pd-image">
			<span className="pd-label">
				{ __( 'Image (optional)', 'university-theme' ) }
			</span>

			{ imageId && imageUrl ? (
				<div className="pd-image__preview">
					<img src={ imageUrl } alt="" />
					<div className="pd-image__actions">
						<button
							type="button"
							className="pd-button"
							onClick={ openLibrary }
						>
							{ __( 'Replace', 'university-theme' ) }
						</button>
						<button
							type="button"
							className="pd-link pd-link--danger"
							onClick={ onRemove }
						>
							{ __( 'Remove image', 'university-theme' ) }
						</button>
					</div>
				</div>
			) : (
				<button
					type="button"
					className="pd-image__empty"
					onClick={ openLibrary }
				>
					{ __( 'Select image', 'university-theme' ) }
				</button>
			) }
		</div>
	);
}
