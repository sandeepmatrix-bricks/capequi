@extends('auth.app')
@section('content')
<style>
  .esg-inner-area{
  padding:80px 0;
  }
  .esg-inner-text{
  }
  .coverimg{
  width:100%;
  margin-top:60px;
  }
  .about-esg-area{
  padding: 80px 0;
  background-color: #f0f5f8;
  }
  .mediax{
  padding: 40px 0 40px 0;
  position:relative;
  }
  .mediax:before {
  content: "";
  height: 200px;
  width: 10px;
  display: inline-block;
  background-color: #0f75b6;
  position: absolute;
  left: -10px;
  bottom: 0px;
  transition: ease 0.5s;
  }
  .mediax img{
  }
  .third-area{
  padding: 0 0 80px 0;
  }
  .third-text{
  }
  .third-area h2{
  margin-top:80px;
  font-size: 30px;
  }
  .second-box-boxes {
  position:relative;
  background-color: #f0f5f8;
  margin: 80px 0 0 0;
  padding: 60px;
  display: inline-block;
  }
  .second-box-boxes:after{
  content: "";
  height: 200px;
  width: 10px;
  display: inline-block;
  background-color: #0f75b6;
  position: absolute;
  right: -10px;
  top: -20px;
  transition: ease 0.5s;
  }
  .second-box-boxes  h2{
  margin-top:0;
  }
</style>
<section class="banner-product-wrap">
  <div class="banner-product-img">
    <img src="https://capequi.com/public/assets/frontend/images/home/2599.webp" class="img-responsive">
  </div>
  <div class="banner-product-breadcrumb-info text-center">
    <!-- <img src="images/logos/amf.png" class="breadcrumb-logo"> -->
    <h2>ESG Advisory : Environmental Social Governance</h2>
  </div>
</section>
<section class="breadcrumb-new-wrap">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="breadcrumb">
          <ul>
            <li><a href="https://capequi.com">Home</a></li>
            <li>ESG</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="esg-inner-area">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="esg-inner-text">
          <p>Regulatory frameworks have evolved over the years to be incorporative of environmental and sustainability practices. Many countries across the world have made it mandatory to have ESG compliance as per the regulations. </p>
          <p>ESG frameworks are a set of parameters that help in reporting ESG initiatives adopted by any organization. There are three types of ESG frameworks, namely Regulatory, Voluntary and Benchmark frameworks.</p>
          <p>Through our advisory vertical, we provide complete range of services in relation to ESG domain to companies for Environmental Social Governance domain. </p>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="capabilities-wrap">
  <div class="container">
    <div class="heading text-center">
      <h2>Our Capabilities</h2>
    </div>
    <div class="row">
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="single-cap-box">
          <div class="cap-img">
            <img src="https://capequi.com/public/assets/frontend/images/esg/strategy.png" class="img-responsive">
            <h3>ESG Strategy</h3>
          </div>
          <div class="divider"></div>
          <div class="cap-text">
            <ul class="listing">
              <li>
                <strong>Capacity Building</strong>
                <p>Training and Awareness Session</p>
              </li>
              <li>
                <strong>Materiality Assessment</strong>
                <p>ESG Risk and Opportunity</p>
              </li>
              <li>
                <strong>Gap Assessment</strong>
                <p>Identify key gaps with respect to improvement</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="single-cap-box">
          <div class="cap-img">
            <img src="https://capequi.com/public/assets/frontend/images/esg/user.png" class="img-responsive">
            <h3>Carbon Accounting</h3>
          </div>
          <div class="divider"></div>
          <div class="cap-text">
            <ul class="listing">
              <li>
                <strong>Scope 1, 2 and 3</strong>
                <p>Calculation of GHG emissions at company level</p>
              </li>
              <li>
                <strong>Energy Assessment</strong>
                <p>Conduct energy analysis and identify key areas of improvement</p>
              </li>
              <li>
                <strong>Life Cycle Assessment (LCA)</strong>
                <p>Conduct LCA of your product or service, identifying key environmental impacts</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="single-cap-box">
          <div class="cap-img">
            <img src="https://capequi.com/public/assets/frontend/images/esg/diamond.png" class="img-responsive">
            <h3>Value Chain</h3>
          </div>
          <div class="divider"></div>
          <div class="cap-text">
            <ul class="listing">
              <li>
                <strong>Supplier Code of Conduct</strong>
                <p>Reviewing current ESG Practices and Drafting</p>
              </li>
              <li>
                <strong>Supplier Assessment</strong>
                <p>Identifying and validating vendor data and conducting ESG assessment</p>
              </li>
              <li>
                <strong>CBAM</strong>
                <p>Conducting Carbon Border Assessment study required by your customer</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="single-cap-box">
          <div class="cap-img">
            <img src="https://capequi.com/public/assets/frontend/images/esg/bar-chart.png" class="img-responsive">
            <h3>Sustainability Report</h3>
          </div>
          <div class="divider"></div>
          <div class="cap-text">
            <ul class="listing">
              <li>
                <strong>Global Framework</strong>
                <p>Adopt a globally accepted reporting framework – GRI, TCFD, UN SDG, IFRS</p>
              </li>
              <li>
                <strong>Impact Calculation</strong>
                <p>Determine social and environmental impact of the business activity</p>
              </li>
              <li>
                <strong>Content and Design</strong>
                <p>Create a print ready SR with stories and design</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="single-cap-box">
          <div class="cap-img">
            <img src="https://capequi.com/public/assets/frontend/images/esg/insurance.png" class="img-responsive">
            <h3>Diligence and Assurance</h3>
          </div>
          <div class="divider"></div>
          <div class="cap-text">
            <ul class="listing">
              <li>
                <strong>ESG Due Diligence</strong>
                <p>Conduct ESG Due Diligence of a new invest prospects</p>
              </li>
              <li>
                <strong>BRSR Core</strong>
                <p>Conduct BRSR validation and third-party audit for gearing up for BRSR Core</p>
              </li>
              <li>
                <strong>Third Party Assurance</strong>
                <p>Conduct Third Party Assurance of Sustainability Report</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="single-cap-box">
          <div class="cap-img">
            <img src="https://capequi.com/public/assets/frontend/images/esg/chat.png" class="img-responsive">
            <h3>Rating Advisory</h3>
          </div>
          <div class="divider"></div>
          <div class="cap-text">
            <ul class="listing">
              <li>
                <strong>GRESB</strong>
                <p>Apply for GRESB rating and improve your GRESB Score</p>
              </li>
              <li>
                <strong>ECO-VADIS</strong>
                <p>Apply to ECOVADIS rating and transition to Platinum tag</p>
              </li>
              <li>
                <strong>DJSI</strong>
                <p>Response to CSA checklist and score improvement advisory</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="single-cap-box">
          <div class="cap-img">
            <img src="https://capequi.com/public/assets/frontend/images/esg/calculator.png" class="img-responsive">
            <h3>Carbon Market</h3>
          </div>
          <div class="divider"></div>
          <div class="cap-text">
            <ul class="listing">
              <li>
                <strong>Carbon Credits</strong>
                <p>Support on register, buying or selling of carbon credits</p>
              </li>
              <li>
                <strong>Renewable Credits</strong>
                <p>Support on register, buying or selling of Renewable credits</p>
              </li>
              <li>
                <strong>Green Bonds</strong>
                <p>Training, Awareness, Assessment of Project and Listing of Climate Bonds</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="single-cap-box">
          <div class="cap-img">
            <img src="https://capequi.com/public/assets/frontend/images/esg/internal.png" class="img-responsive">
            <h3>Communication</h3>
          </div>
          <div class="divider"></div>
          <div class="cap-text">
            <ul class="listing">
              <li>
                <strong>Integrated Report</strong>
                <p>Developing end to end IR with content and design</p>
              </li>
              <li>
                <strong>Annual Report</strong>
                <p>Capability to publish end to end AR with embedded ESG Sections</p>
              </li>
              <li>
                <strong>Microsites</strong>
                <p>Build Microsites on ESG and Sustainability</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="single-cap-box">
          <div class="cap-img">
            <img src="https://capequi.com/public/assets/frontend/images/esg/analytics.png" class="img-responsive">
            <h3>Research</h3>
          </div>
          <div class="divider"></div>
          <div class="cap-text">
            <ul class="listing">
              <li>
                <strong>Supplier Data</strong>
                <p>Get your supplier ESG score with D&B’s tech solution embedded with advisory</p>
              </li>
              <li>
                <strong>ESG Research</strong>
                <p>Conduct technical research on the ESG capabilities</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="single-cap-box">
          <div class="cap-img">
            <img src="https://capequi.com/public/assets/frontend/images/esg/connection.png" class="img-responsive">
            <h3>Tech Support</h3>
          </div>
          <div class="divider"></div>
          <div class="cap-text">
            <ul class="listing">
              <li>
                <strong>ESG Tech Implementation</strong>
                <p>Identification and mapping of data, suggesting new fields for development and user handholding for effective tech implementation</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!--<section class="about-esg-area">-->
<!--  <div class="container">-->
<!--    <div class="row">-->
<!--      <div class="col-md-12">-->
<!--        <div class="heading text-center">-->
<!--          <h2>What is CBAM? </h2>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--    <div class="row">-->
<!--      <div class="col-md-6 col-sm-6 col-xs-12">-->
<!--        <div class="mediax">-->
<!--          <img src="https://capequi.com/public/assets/frontend/images/home/1195.jpg" alt="" class="img-responsive">-->
<!--        </div>-->
<!--      </div>-->
<!--      <div class="col-md-6 col-sm-6 col-xs-12">-->
<!--        <div class="portfolio-text" data-aos="fade-up" data-aos-duration="1000">-->
<!--          <p>Carbon Border Adjustment Mechanism (CBAM) is a part of the European Union’s (EU) ‘fit for 55’ package, which aims to reduce carbon emissions by 55% by the year 2030 when compared to carbon emissions from the 1990s. Carbon emissions are one of the main causes of global warming with industrialized carbon emissions being one of the major contributors. In October 2023, the European Union issued a circular, E_2072/2023, under regulation 2023/956 introducing CBAM. The circular specifies what CBAM would overlook while providing a detailed roadmap for the implementation of this regulation. CBAM was put in place to cut down practices where businesses relocate their production units to countries without stringent environmental regulations. Alongside this will only further degrade the environmental conditions of underdeveloped or developing countries. </p>-->
<!--          <p>CBAM targets global producers to produce a sustainability certificate where they can declare what sustainability interventions have been utilized. The CBAM regulations came into effect on 1st October 2023, however, this is the transitional phase decided by the EU. From 1st October 2023 to 31st December 2025, reporting obligations are applicable only for importers and exporters. From 1st January 2026, only registered businesses will be allowed to import CBAM goods. EU partner states are required to monitor the movements of these goods. The businesses required to register under CBAM regulations may register their business on 1st January 2025. </p>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->
<section class="third-area">
  <div class="container">
    <!--<div class="row">-->
    <!--  <div class="col-md-12">-->
    <!--    <div class="heading " data-aos="fade-up" data-aos-duration="1000">-->
    <!--      <h2>Significance   </h2>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->
    <!--<div class="row">-->
    <!--  <div class="col-lg-12">-->
    <!--    <div class="third-text">-->
    <!--      <p>The primary goal of the Carbon Border Adjustment Mechanism Regulation is to equalize the cost of carbon between domestic products and imports, thereby preventing companies from relocating production to countries with laxer carbon regulations. This ensures that the EU’s climate objectives are met without putting its industries at a competitive disadvantage. CBAM requirements ensure that EU exporters are not in a disadvantageous position as compared to importers of the same goods.  </p>-->
    <!--      <p>As CBAM targets carbon-intensive sectors, it increases the cost of these imports, pushing global producers towards the adoption of greener technologies. This could lead to a 10-20% reduction in CO2 emissions from these sectors by 2030 (European Commission, 2021).    </p>-->
    <!--      <p>By integrating climate policy and trade regulation, Carbon Border Adjustment Mechanism establishes a model for future regulations. Implementing ESG frameworks like CBAM can ensure sustainable economic growth where nobody is at a loss. CBAM establishes a global harmony for environmental standards by mandating the parameter for exporters beyond the lines of the EU.  </p>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->
    <!--<div class="row">-->
    <!--  <div class="col-md-12">-->
    <!--    <img src="https://capequi.com/public/assets/frontend/images/home/27710.jpg" alt=""  class="img-responsive coverimg">-->
    <!--  </div>-->
    <!--</div>-->
    <!--<div class="row second-box-boxes">-->
    <!--  <div class="col-md-12">-->
    <!--    <div class="heading " data-aos="fade-up" data-aos-duration="1000">-->
    <!--      <h2>How is CBAM Impacting Indian Companies?    </h2>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--  <div class="col-lg-12">-->
    <!--    <div class="third-text">-->
    <!--      <p>The implementation of Carbon Border Adjustment Mechanism would impact Indian companies drastically. The exports affected by CBAM regulations are estimated to be over $37 billion. CBAM is expected to impose a 20-35% tax on the products mentioned above. Also, Indian exporters need to produce CBAM certificates to trade in the European Economic Area (EEA).  </p>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->
    <!--<div class="row">-->
    <!--  <div class="col-md-12">-->
    <!--    <div class="heading " data-aos="fade-up" data-aos-duration="1000">-->
    <!--      <h2>What is BRSR ? </h2>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->
    <div class="row">
      <div class="col-lg-12">
        <!--<div class="third-text">-->
        <!--  <p>BRSR is a mandated framework for reporting ESG practices in India. BRSR was introduced by the Securities and Exchange Board of India (SEBI) in 2019. This framework having its roots in India can assist companies in following the Carbon Border Adjustment Mechanism regulations with ease. By incorporating BRSR, Indian companies gain advantage in getting CBAM certificates.  </p>-->
        <!--  <p>Life Cycle Assessment (LCA) is a one-stop solution for assessing the environmental impacts of produced goods over a complete life cycle. For example, the manufacturing of a metal nut would be considered from the extraction of metal to the final deliverable product i.e. a nut. This detailed analysis aligns seamlessly with CBAM’s focus on the carbon content of imported goods. Data from LCA can be utilized to meet CBAM’s stringent reporting requirements, ensuring that emissions are accurately measured and reported. Furthermore, LCA encourages innovation in techniques to reduce environmental impacts through the supply chain, which can incentivize CBAM’s costs on carbon emissions, driving companies towards greener technologies and more sustainable practices.  </p>-->
        <!--  <p>The interrelationship between CBAM, BRSR, and LCA centers on their shared emphasis on sustainability, transparency, and accountability. By integrating data from these frameworks, companies can maintain a consistent position on their environmental performance by addressing sustainability at both strategic and operational levels. Moreover, it also reduces regulatory risks and enhances market share for exports in the EU.  </p>-->
        <!--</div>-->
        <!--<div class="text-left mT40" data-aos="fade-up" data-aos-duration="1000">-->
        <!--    <a href="https://capequi.com/public/assets/frontend/images/home/ESG_Pitch_Capequi_Updated.pdf" class="btn" target="_blank">Download Brochure</a>-->
        <!--</div>-->
        <div class="donwload-text">
          <h3>For more information, kindly download brochure.</h3>
          <a class="btn" href="https://capequi.com/public/assets/frontend/images/home/ESG_Pitch_Capequi_Updated.pdf" target="_blank">Download </a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection