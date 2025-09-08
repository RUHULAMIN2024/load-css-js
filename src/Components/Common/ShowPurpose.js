import { useEffect } from "react";

export default function ShowPurpose({ attributes }) {
  useEffect(() => {
    if (window.Swiper) {
      new window.Swiper(".swiper", {
        direction: "horizontal",
        loop: true,
        autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        scrollbar: {
          el: ".swiper-scrollbar",
        },
      });
    }
  }, []);

  return (
    <div className="swiper">
      <div  className="swiper-wrapper">
        <div className="swiper-slide slide1">Slide 1</div>
        <div className="swiper-slide slide2">Slide 2</div>
        <div className="swiper-slide slide3">Slide 3</div>
      </div>

      <div className="swiper-pagination"></div>
      <div className="swiper-button-prev"></div>
      <div className="swiper-button-next"></div>
      <div className="swiper-scrollbar"></div>
    </div>
  );
}
