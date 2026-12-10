import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import SectionRow from './SectionRow';

let keyCounter = 0;
const newKey = () => `section-${ ++keyCounter }`;

const YEAR_PATTERN = /^\d{4}-\d{2}$/;

export default function App( { initial } ) {
	const [ year, setYear ] = useState( initial.academic_year || '' );
	const [ duration, setDuration ] = useState( initial.duration || '' );
	const [ applyUrl, setApplyUrl ] = useState( initial.apply_url || '' );
	const [ sections, setSections ] = useState( () =>
		( initial.content_sections || [] ).map( ( section ) => ( {
			...section,
			key: newKey(),
			open: false,
		} ) )
	);

	const yearInvalid = year !== '' && ! YEAR_PATTERN.test( year );

	// Repeater actions. All return a new array.
	const addSection = () =>
		setSections( ( rows ) => [
			...rows,
			{
				key: newKey(),
				title: '',
				description: '',
				image_id: 0,
				image_url: '',
				open: true,
			},
		] );

	const updateSection = ( index, changes ) =>
		setSections( ( rows ) =>
			rows.map( ( row, i ) =>
				i === index ? { ...row, ...changes } : row
			)
		);

	const removeSection = ( index ) =>
		setSections( ( rows ) => rows.filter( ( row, i ) => i !== index ) );

	const moveSection = ( from, to ) =>
		setSections( ( rows ) => {
			if ( to < 0 || to >= rows.length ) {
				return rows;
			}
			const copy = [ ...rows ];
			const [ moved ] = copy.splice( from, 1 );
			copy.splice( to, 0, moved );
			return copy;
		} );

	const setAllOpen = ( open ) =>
		setSections( ( rows ) => rows.map( ( row ) => ( { ...row, open } ) ) );

	// What PHP receives: UI-only keys removed.
	const payload = JSON.stringify( {
		academic_year: year,
		duration,
		apply_url: applyUrl,
		content_sections: sections.map(
			( { title, description, image_id: imageId } ) => ( {
				title,
				description,
				image_id: imageId,
			} )
		),
	} );

	return (
		<div className="pd">
			<input type="hidden" name="program_details" value={ payload } />

			<div className="pd-card pd-fields">
				<div
					className={ `pd-field${ yearInvalid ? ' has-error' : '' }` }
				>
					<label htmlFor="pd-year">
						{ __( 'Academic year', 'university-theme' ) }
					</label>
					<input
						id="pd-year"
						type="text"
						value={ year }
						placeholder="2025-26"
						aria-invalid={ yearInvalid }
						aria-describedby="pd-year-help"
						onChange={ ( event ) => setYear( event.target.value ) }
					/>
					<p id="pd-year-help" className="pd-help">
						{ yearInvalid
							? __(
									'Use the format 2025-26.',
									'university-theme'
								)
							: __( 'Format: YYYY-YY', 'university-theme' ) }
					</p>
				</div>

				<div className="pd-field">
					<label htmlFor="pd-duration">
						{ __( 'Duration', 'university-theme' ) }
					</label>
					<input
						id="pd-duration"
						type="text"
						value={ duration }
						placeholder="3 Years"
						maxLength={ 50 }
						onChange={ ( event ) =>
							setDuration( event.target.value )
						}
					/>
				</div>

				<div className="pd-field pd-field--wide">
					<label htmlFor="pd-apply">
						{ __( 'Apply URL', 'university-theme' ) }
					</label>
					<input
						id="pd-apply"
						type="url"
						value={ applyUrl }
						placeholder="https://"
						onChange={ ( event ) =>
							setApplyUrl( event.target.value )
						}
					/>
				</div>
			</div>

			<div className="pd-card">
				<div className="pd-sections-header">
					<h3>{ __( 'Content sections', 'university-theme' ) }</h3>
					{ sections.length > 0 && (
						<div className="pd-toolbar">
							<button
								type="button"
								className="pd-link"
								onClick={ () => setAllOpen( true ) }
							>
								{ __( 'Expand all', 'university-theme' ) }
							</button>
							<button
								type="button"
								className="pd-link"
								onClick={ () => setAllOpen( false ) }
							>
								{ __( 'Collapse all', 'university-theme' ) }
							</button>
						</div>
					) }
				</div>

				{ sections.length === 0 && (
					<p className="pd-empty">
						{ __(
							'No sections yet. Add the first one below.',
							'university-theme'
						) }
					</p>
				) }

				<ol className="pd-sections">
					{ sections.map( ( section, index ) => (
						<SectionRow
							key={ section.key }
							section={ section }
							index={ index }
							total={ sections.length }
							onChange={ ( changes ) =>
								updateSection( index, changes )
							}
							onRemove={ () => removeSection( index ) }
							onMove={ ( to ) => moveSection( index, to ) }
						/>
					) ) }
				</ol>

				<button
					type="button"
					className="pd-button pd-button--primary"
					onClick={ addSection }
				>
					{ __( '+ Add section', 'university-theme' ) }
				</button>
			</div>
		</div>
	);
}
