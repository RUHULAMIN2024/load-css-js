
import { __ } from '@wordpress/i18n';
import { InspectorControls, BlockControls, AlignmentToolbar } from '@wordpress/block-editor';
import { TabPanel } from '@wordpress/components';
import { tabController } from '../../../../../bpl-tools/utils/functions';
import General from './General/General';
import Style from './Style/Style';
import { generalStyleTabs } from '../../../utils/options';

const Settings = ({ attributes, setAttributes }) => {

	return <>
		<InspectorControls>
			

			<TabPanel className='bPlTabPanel wp-block-ralcj-load-css-js' activeClass='activeTab' tabs={generalStyleTabs} onSelect={tabController}>
				{
					tab => <>
						{'general' === tab.name && <General attributes={attributes} setAttributes={setAttributes} />}

						{'style' === tab.name && <Style attributes={attributes} setAttributes={setAttributes} />}
					</>
				}
			</TabPanel>
		</InspectorControls>


		
	</>;
};
export default Settings;