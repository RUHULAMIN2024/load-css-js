import { withSelect } from "@wordpress/data";
import { useBlockProps } from "@wordpress/block-editor";
import Settings from "./Settings/Settings";
import Style from "../Common/Style";
import ShowPurpose from "../Common/ShowPurpose";
import ClipBoard from "../../utils/ClipBoard";

const Edit = (props) => {
  const { attributes, setAttributes, clientId, device, postType, postId } =
    props;

  return (
    <>
      <Settings
        {...{ attributes, setAttributes, device, clientId, postType }}
      />

      <div {...useBlockProps()}>
        <Style attributes={attributes} id={`block-${clientId}`} />

        {postType == "slider" && (
          <ClipBoard shortcode={`[slider id=${postId}]`} />
        )}

        <div className="">
          <ShowPurpose
            attributes={attributes}
            postType={postType}
            postId={postId}
          />
        </div>
      </div>
    </>
  );
};

export default withSelect((select) => {
  const { getDeviceType, getCurrentPostType, getCurrentPostId } =
    select("core/editor");

  return {
    device: getDeviceType()?.toLowerCase(),
    postType: getCurrentPostType(),
    postId: getCurrentPostId(),
  };
})(Edit);
