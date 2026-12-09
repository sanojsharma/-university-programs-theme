import { __, sprintf } from '@wordpress/i18n';
import ImagePicker from './ImagePicker';

export default function SectionRow( {
	section,
	index,
	total,
	onChange,
	onRemove,
	onMove,
} ) {
	const bodyId = `pd-section-body-${ section.key }`;
	const number = index + 1;
	const heading =
		section.title || __( '(Untitled section)', 'university-theme' );

	const confirmRemove = () => {
		// eslint-disable-next-line no-alert
		if (
			window.confirm( __( 'Remove this section?', 'university-theme' ) )
		) {
			onRemove();
		}
	};

	return (
		<li className={ `pd-section${ section.open ? ' is-open' : '' }` }>
			<div className="pd-section__header">
				<button
					type="button"
					className="pd-section__toggle"
					aria-expanded={ section.open }
					aria-controls={ bodyId }
					onClick={ () => onChange( { open: ! section.open } ) }
				>
					<span className="pd-section__number">{ number }</span>
					<span className="pd-section__title">{ heading }</span>
					<span className="pd-section__chevron" aria-hidden="true" />
				</button>

				<div className="pd-section__actions">
					<button
						type="button"
						className="pd-icon-button"
						disabled={ index === 0 }
						onClick={ () => onMove( index - 1 ) }
						/* translators: %d: section number. */
						aria-label={ sprintf(
							__( 'Move section %d up', 'university-theme' ),
							number
						) }
					>
						↑
					</button>
					<button
						type="button"
						className="pd-icon-button"
						disabled={ index === total - 1 }
						onClick={ () => onMove( index + 1 ) }
						/* translators: %d: section number. */
						aria-label={ sprintf(
							__( 'Move section %d down', 'university-theme' ),
							number
						) }
					>
						↓
					</button>
					<button
						type="button"
						className="pd-icon-button pd-icon-button--danger"
						onClick={ confirmRemove }
						/* translators: %d: section number. */
						aria-label={ sprintf(
							__( 'Remove section %d', 'university-theme' ),
							number
						) }
					>
						×
					</button>
				</div>
			</div>

			{ section.open && (
				<div id={ bodyId } className="pd-section__body">
					<div
						className={ `pd-field${ section.title ? '' : ' has-warning' }` }
					>
						<label htmlFor={ `${ bodyId }-title` }>
							{ __( 'Title', 'university-theme' ) }
						</label>
						<input
							id={ `${ bodyId }-title` }
							type="text"
							value={ section.title }
							onChange={ ( event ) =>
								onChange( { title: event.target.value } )
							}
						/>
						{ ! section.title && (
							<p className="pd-help">
								{ __(
									'Required. Sections without a title are not saved.',
									'university-theme'
								) }
							</p>
						) }
					</div>

					<div className="pd-field">
						<label htmlFor={ `${ bodyId }-description` }>
							{ __( 'Description', 'university-theme' ) }
						</label>
						<textarea
							id={ `${ bodyId }-description` }
							rows={ 4 }
							value={ section.description }
							onChange={ ( event ) =>
								onChange( { description: event.target.value } )
							}
						/>
					</div>

					<ImagePicker
						imageId={ section.image_id }
						imageUrl={ section.image_url }
						onSelect={ ( image ) =>
							onChange( {
								image_id: image.id,
								image_url: image.url,
							} )
						}
						onRemove={ () =>
							onChange( { image_id: 0, image_url: '' } )
						}
					/>
				</div>
			) }
		</li>
	);
}
