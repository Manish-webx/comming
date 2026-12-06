@extends('front.include.master')

@section('content')
      <!--Breadcrumb section starts-->
      <section class="sub-header-main-amwd-section" style="background:linear-gradient(0deg, rgba(0,0,0,.5), rgba(0,0,0,.5)), url({{ URL::asset('front/images/sub-header/career.jpg') }});   
         background-size: cover; background-position: center; background-repeat: no-repeat;">
         <div class="container bt_bb_port port">
            <h1><span class="bt_bb_headline_content"><span>Career</span></span></h1>
         </div>
      </section>
      <!--Breadcrumb section ends-->
      <main>
         <div class="space-2"></div>
         <section class="sticy-stop">
            <div class="container">
               <div class="row">
                  <div class="col-md-12">
                     <div class="newarea-list">
                        <div class="about-listing">
                           <h2>Overview</h2>
                           <p><b>Join Our Talent Community!</b></p>
                           <p>Come and find your place in our community of people who constantly endeavor to keep the market knowledge up to date. At ElitePro, we believe in emphasizing absolute autonomy at all work levels, along with cherishing the process of conquering individual and group goals.</p>
                           <p>We treat our ethos as the foundation to strive in the market. Our fundamentals include integrity, teamwork, innovativeness, a user-centric approach, and transparency. Moreover, while working at ElitePro, our employees get the benefits of achieving supersonic growth, highly competitive appraisals & compensation, and working in a dynamic environment. </p>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="clearfix"></div>
            </div>
         </section>
         <section class="career-main">
            <div class="container">
               <div class="row">
                  <div class="col-md-4 jobCategory">
                     <div class="tabs">
                        <h3 class="headLine">Current Openings</h3>
                        <ul>
                           <li data-role="job1" class="allopening active">All Openings (4)</li>
                           <li data-role="job2" class="sales">Sales (3)</li>
                           <li data-role="job3" class="sales">𝐓𝐞𝐥𝐥𝐞 𝐂𝐚𝐥𝐥𝐞𝐫𝐬 (1)</li>
                        </ul>
                     </div>
                  </div>
                  <div class="col-md-8 jobListing">
                     <div class="jobWpr">
                        <div id="job1" class="active">
                           <h2 class="jobHeadline">All Openings</h2>
                           <!-- Job-1 -->
                           <div data-target="#jobHolder" data-toggle="modal" data-role="#𝐒𝐚𝐥𝐞𝐬𝐄𝐱𝐞𝐜𝐮𝐭𝐢𝐯𝐞" class="jobRow">
                              <div class="col-sm-9 col-xs-12 pL0">
                                 <h4 class="jobTitle">Job Title: <span>  𝐒𝐚𝐥𝐞𝐬 𝐄𝐱𝐞𝐜𝐮𝐭𝐢𝐯𝐞</span></h4>
                                 <ul class="jobDetails">
                                    <li>Experience: <span>  1 to 3 years</span></li>
                                    <li>Location: <span>Gurugram</span></li>
                                 </ul>
                                 <div class="jobSkill"><span>Sales</span></div>
                              </div>
                              <div class="col-sm-3 col-xs-12 pR10">
                                 <a class="redBt bt2">Know More</a>
                              </div>
                           </div>
                           <!-- Job-2 -->
                           <div data-target="#jobHolder" data-toggle="modal" data-role="#𝐓𝐞𝐥𝐥𝐞𝐂𝐚𝐥𝐥𝐞𝐫𝐬" class="jobRow">
                              <div class="col-sm-9 col-xs-12 pL0">
                                 <h4 class="jobTitle">Job Title: <span>𝐓𝐞𝐥𝐥𝐞 𝐂𝐚𝐥𝐥𝐞𝐫𝐬 </span></h4>
                                 <ul class="jobDetails">
                                    <li>Experience: <span> 1to 3 years</span></li>
                                    <li>Location: <span>Gurugram</span></li>
                                 </ul>
                                 <div class="jobSkill"><span>𝐓𝐞𝐥𝐥𝐞 𝐂𝐚𝐥𝐥𝐞𝐫𝐬</span></div>
                              </div>
                              <div class="col-sm-3 col-xs-12 pR10">
                                 <a class="redBt bt2">Know More</a>
                              </div>
                           </div>
                           <!-- Job-3 -->
                           <div data-target="#jobHolder" data-toggle="modal" data-role="#𝐒𝐚𝐥𝐞𝐬𝐌𝐚𝐧𝐚𝐠𝐞𝐫" class="jobRow">
                              <div class="col-sm-9 col-xs-12 pL0">
                                 <h4 class="jobTitle">Job Title: <span>𝐒𝐚𝐥𝐞𝐬 𝐌𝐚𝐧𝐚𝐠𝐞𝐫</span></h4>
                                 <ul class="jobDetails">
                                    <li>Experience: <span> 3 to 5 years</span></li>
                                    <li>Location: <span>Gurugram</span></li>
                                 </ul>
                                 <div class="jobSkill"><span>Sales</span></div>
                              </div>
                              <div class="col-sm-3 col-xs-12 pR10">
                                 <a class="redBt bt2">Know More</a>
                              </div>
                           </div>
                           <!-- Job-4 -->
                           <div data-target="#jobHolder" data-toggle="modal" data-role="#𝐒𝐫𝐌𝐚𝐧𝐚𝐠𝐞𝐫𝐒𝐚𝐥𝐞𝐬" class="jobRow">
                              <div class="col-sm-9 col-xs-12 pL0">
                                 <h4 class="jobTitle">Job Title: <span>𝐒𝐫. 𝐌𝐚𝐧𝐚𝐠𝐞𝐫 𝐒𝐚𝐥𝐞𝐬</span></h4>
                                 <ul class="jobDetails">
                                    <li>Experience: <span>3 to 5 years</span></li>
                                    <li>Location: <span> Gurugram</span></li>
                                 </ul>
                                 <div class="jobSkill"><span>Sales</span></div>
                              </div>
                              <div class="col-sm-3 col-xs-12 pR10">
                                 <a class="redBt bt2">Know More</a>
                              </div>
                           </div>
                        </div>
                        <div id="job2">
                           <h2 class="jobHeadline">Jobs in Sales</h2>
                           <!-- Job-1 -->
                           <div data-target="#jobHolder" data-toggle="modal" data-role="#𝐒𝐚𝐥𝐞𝐬𝐄𝐱𝐞𝐜𝐮𝐭𝐢𝐯𝐞" class="jobRow">
                              <div class="col-sm-9 col-xs-12 pL0">
                                 <h4 class="jobTitle">Job Title: <span>  𝐒𝐚𝐥𝐞𝐬 𝐄𝐱𝐞𝐜𝐮𝐭𝐢𝐯𝐞</span></h4>
                                 <ul class="jobDetails">
                                    <li>Experience: <span>  1 to 3 years</span></li>
                                    <li>Location: <span>Gurugram</span></li>
                                 </ul>
                                 <div class="jobSkill"><span>Sales</span></div>
                              </div>
                              <div class="col-sm-3 col-xs-12 pR10">
                                 <a class="redBt bt2">Know More</a>
                              </div>
                           </div>
                           <!-- Job-2 -->
                           <div data-target="#jobHolder" data-toggle="modal" data-role="#𝐒𝐚𝐥𝐞𝐬𝐌𝐚𝐧𝐚𝐠𝐞𝐫" class="jobRow">
                              <div class="col-sm-9 col-xs-12 pL0">
                                 <h4 class="jobTitle">Job Title: <span>𝐒𝐚𝐥𝐞𝐬 𝐌𝐚𝐧𝐚𝐠𝐞𝐫</span></h4>
                                 <ul class="jobDetails">
                                    <li>Experience: <span> 3 to 5 years</span></li>
                                    <li>Location: <span>Gurugram</span></li>
                                 </ul>
                                 <div class="jobSkill"><span>Sales</span></div>
                              </div>
                              <div class="col-sm-3 col-xs-12 pR10">
                                 <a class="redBt bt2">Know More</a>
                              </div>
                           </div>
                           <!-- Job-3 -->
                           <div data-target="#jobHolder" data-toggle="modal" data-role="#𝐒𝐫𝐌𝐚𝐧𝐚𝐠𝐞𝐫𝐒𝐚𝐥𝐞𝐬" class="jobRow">
                              <div class="col-sm-9 col-xs-12 pL0">
                                 <h4 class="jobTitle">Job Title: <span>𝐒𝐫. 𝐌𝐚𝐧𝐚𝐠𝐞𝐫 𝐒𝐚𝐥𝐞𝐬</span></h4>
                                 <ul class="jobDetails">
                                    <li>Experience: <span>3 to 5 years</span></li>
                                    <li>Location: <span> Gurugram</span></li>
                                 </ul>
                                 <div class="jobSkill"><span>Sales</span></div>
                              </div>
                              <div class="col-sm-3 col-xs-12 pR10">
                                 <a class="redBt bt2">Know More</a>
                              </div>
                           </div>
                        </div>
                        <div id="job3">
                           <h2 class="jobHeadline">Jobs in 𝐓𝐞𝐥𝐥𝐞 𝐂𝐚𝐥𝐥𝐞𝐫𝐬</h2>
                           <!-- Job-1 -->
                           <div data-target="#jobHolder" data-toggle="modal" data-role="#𝐓𝐞𝐥𝐥𝐞𝐂𝐚𝐥𝐥𝐞𝐫𝐬" class="jobRow">
                              <div class="col-sm-9 col-xs-12 pL0">
                                 <h4 class="jobTitle">Job Title: <span>𝐓𝐞𝐥𝐥𝐞 𝐂𝐚𝐥𝐥𝐞𝐫𝐬 </span></h4>
                                 <ul class="jobDetails">
                                    <li>Experience: <span> 1to 3 years</span></li>
                                    <li>Location: <span>Gurugram</span></li>
                                 </ul>
                                 <div class="jobSkill"><span>Telle Callers</span></div>
                              </div>
                              <div class="col-sm-3 col-xs-12 pR10">
                                 <a class="redBt bt2">Know More</a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!--Modal Start  -->
         <div class="modal fade bs-example-modal-lg" id="jobHolder" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="background-color: #fff;">
               <div class="modal-content">
                  <div class="modal-header">
                     <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                     <h4 class="modal-title" id="myLargeModalLabel">&nbsp;</h4>
                  </div>
                  <div class="modal-body">
                     <div id="𝐒𝐚𝐥𝐞𝐬𝐄𝐱𝐞𝐜𝐮𝐭𝐢𝐯𝐞" class="jobContainer">
                        <div class="uiTitle"><strong>𝐒𝐚𝐥𝐞𝐬 𝐄𝐱𝐞𝐜𝐮𝐭𝐢𝐯𝐞</strong></div>
                        <p><strong>Experience:</strong> 1 - 3 Years
                           <br/>
                           <strong>Location:</strong> Gurugram
                        </p>
                        <div class="jobRequirement">
                           <h3>Roles and Responsibilities:</h3>
                           <p></p>
                           <ul class="skills">
                              <li>Identify sales leads, pitch our projects to new clients and maintain a good working relationship with new contacts.</li>
                              <li>Generation of Potential Leads through Cold Calls.</li>
                              <li>Following up new business opportunities and setting up meetings.</li>
                              <li>Relevant Experience in Real estate sector will be preferred.</li>
                              <li>Organizing sales visits, presenting products to achieve their monthly targets.</li>
                              <li>Provide the best possible solution to customers.</li>
                              <li>To ensure that the targets are achieved according to the business plan.</li>
                              <li>Highly self- motivated and ambitious in achieving goals.</li>
                              <li>Negotiate terms and close the deal.</li>
                              <li>Key responsibility would be to generate business for the organization.</li>
                              <li>Hardworking and efficient.</li>
                              <li>Desired Candidate Profile.</li>
                              <li>Excellent convincing and communication skills.</li>
                              <li>Prior Experience of Real Estate will be preferred.</li>
                           </ul>
                        </div>
                        <div class="contactEmail">
                           <strong>To apply on this job, email your resume at </strong>
                           <a href="mailto:hr@eliteproinfra.com" class="email">hr@eliteproinfra.com</a>
                        </div>
                     </div>
                     <div id="𝐓𝐞𝐥𝐥𝐞𝐂𝐚𝐥𝐥𝐞𝐫𝐬" class="jobContainer">
                        <div class="uiTitle"><strong>𝐓𝐞𝐥𝐥𝐞 𝐂𝐚𝐥𝐥𝐞𝐫𝐬</strong></div>
                        <p><strong>Experience:</strong> 1 - 3 Years
                           <br/>
                           <strong>Location:</strong> Gurugram
                        </p>
                        <div class="jobRequirement">
                           <h3>Roles and Responsibilities:</h3>
                           <ul class="skills">
                              <li>Identify sales leads, pitch our projects to new clients and maintain a good working relationship with new contacts.</li>
                              <li>Generation of Potential Leads through Cold Calls.</li>
                              <li>Following up new business opportunities and setting up meetings.</li>
                              <li>Relevant Experience in Real estate sector will be preferred.</li>
                              <li>Organizing sales visits, presenting products to achieve their monthly targets.</li>
                              <li>Provide the best possible solution to customers.</li>
                              <li>To ensure that the targets are achieved according to the business plan.</li>
                              <li>Highly self- motivated and ambitious in achieving goals.</li>
                              <li>Negotiate terms and close the deal.</li>
                              <li>Key responsibility would be to generate business for the organization.</li>
                              <li>Hardworking and efficient.</li>
                              <li>Desired Candidate Profile.</li>
                              <li>Excellent convincing and communication skills.</li>
                              <li>Prior Experience of Real Estate will be preferred.</li>
                           </ul>
                        </div>
                        <div class="contactEmail">
                           <strong>To apply on this job, email your resume at </strong>
                           <a href="mailto:hr@eliteproinfra.com" class="email">hr@eliteproinfra.com</a>
                        </div>
                     </div>
                     <div id="𝐒𝐚𝐥𝐞𝐬𝐌𝐚𝐧𝐚𝐠𝐞𝐫" class="jobContainer">
                        <div class="uiTitle"><strong>𝐒𝐚𝐥𝐞𝐬 𝐌𝐚𝐧𝐚𝐠𝐞𝐫</strong></div>
                        <p><strong>Experience:</strong> 3 to 5 Years
                           <br/>
                           <strong>Location:</strong> Gurugram
                        </p>
                        <div class="jobRequirement">
                           <h3>Roles and Responsibilities::</h3>
                           <ul class="skills">
                              <li>To achieve all targets from the Pre sales team.</li>
                              <li>Monitoring the team calls and lining up site visits of clients.</li>
                              <li>Doing strong follow up with the clients.</li>
                              <li>Doing end to end closing.</li>
                              <li>Should be self sufficient and responsible for achieving set goals every month.</li>
                              <li>Maintaining data tracker in excel sheet.</li>
                              <li>Doing personal calls and lining up client visit and closing them.</li>
                              <li>Help team to search new properties and post them on portal.</li>
                           </ul>
                           <p></p>
                        </div>
                        <div class="contactEmail">
                           <strong>To apply on this job, email your resume at </strong>
                           <a href="mailto:hr@eliteproinfra.com" class="email">hr@eliteproinfra.com</a>
                        </div>
                     </div>
                     <div id="𝐒𝐫𝐌𝐚𝐧𝐚𝐠𝐞𝐫𝐒𝐚𝐥𝐞𝐬" class="jobContainer">
                        <div class="uiTitle"><strong>𝐒𝐫. 𝐌𝐚𝐧𝐚𝐠𝐞𝐫 𝐒𝐚𝐥𝐞𝐬</strong></div>
                        <p><strong>Experience:</strong> 3 to 5 years
                           <br/>
                           <strong>Location:</strong> Gurugram
                        </p>
                        <div class="jobRequirement">
                           <h3>Roles and Responsibilities::</h3>
                           <ul class="skills">
                              <li>To achieve all targets from the Pre sales team.</li>
                              <li>Monitoring the team calls and lining up site visits of clients.</li>
                              <li>Doing strong follow up with the clients.</li>
                              <li>Doing end to end closing.</li>
                              <li>Should be self sufficient and responsible for achieving set goals every month.</li>
                              <li>Maintaining data tracker in excel sheet.</li>
                              <li>Doing personal calls and lining up client visit and closing them.</li>
                              <li>Help team to search new properties and post them on portal.</li>
                           </ul>
                           <p></p>
                        </div>
                        <div class="contactEmail">
                           <strong>To apply on this job, email your resume at </strong>
                           <a href="mailto:hr@eliteproinfra.com" class="email">hr@eliteproinfra.com</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         </div>
         </div>
         <div class="clearfix"></div>
         <div class="space-2"></div>
      </main>
@endsection