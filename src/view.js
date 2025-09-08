import { createRoot } from 'react-dom/client';
import './style.scss';
import Style from './Components/Common/Style';
import ShowPurpose from './Components/Common/ShowPurpose';

document.addEventListener('DOMContentLoaded', () => {
	const blockNameEls = document.querySelectorAll('.wp-block-ralcj-load-css-js');
	blockNameEls.forEach(blockNameEl => {
		const attributes = JSON.parse(blockNameEl.dataset.attributes);

		createRoot(blockNameEl).render(<>
			<Style attributes={attributes} id={blockNameEl.id} />
			
			<ShowPurpose  attributes={attributes} />
		</>);

		blockNameEl?.removeAttribute('data-attributes');
	});
});