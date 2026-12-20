@extends('frontend.lia-collage.layouts.app')

@section('content')
    <div class="private-page-container">
        <div class="private-page py-5">

            <!-- Back Button -->
            <div class="py-6 pb-5">
                <a href="{{ route('student.dashboard') }}"
                    class="btn btn-success d-inline-flex align-items-center gap-2 px-5 py-3" style="font-size: 16px">
                    <i class="bi bi-arrow-left"></i>
                    Back to Dashboard
                </a>
            </div>
            

            <div class="">
                <div class="et_pb_module et_pb_post_content et_pb_post_content_0_tb_body">




                    <h1><span style="color: #132b4e;">NDIS Support Coordination Policy and Procedure</span></h1>
                    <h1><span style="color: #132b4e;">(SS5)</span></h1>
                    <ul></ul>
                    <h2><span style="color: #e6bb73;">Policy Statement</span></h2>
                    <p>This policy outlines the procedure to be followed at LMS to support client who have been
                        approved as a participant in the NDIS scheme.</p>
                    <p>The procedure outlines how NDIS Plan Managers and NDIS Support Coordinators within LMS will
                        assist clients to understand and implement their NDIS plans, use their NDIS funded budgets and what
                        administration reporting processes must be followed to meet NDIS compliance.</p>
                    <ul></ul>
                    <h2><span style="color: #e6bb73;">Scope</span></h2>
                    <p>This policy applies to staff, management, contractors and volunteers of LMS.</p>
                    <ul></ul>
                    <h2><span style="color: #e6bb73;">Background</span></h2>
                    <p>At LMS, we uphold and protect the rights and dignity of clients in our care. We commit to
                        adopting person centred, right based approaches in providing and understanding of the NDIS, its
                        systems and implementation.</p>
                    <ul></ul>
                    <h2><span style="color: #e6bb73;">Legislative Requirements</span></h2>
                    <ul>
                        <li>National Disability Insurance Scheme Act 2013</li>
                        <li>Disability Discrimination Act 1992</li>
                        <li>Age Discrimination Act 1992</li>
                        <li>Australian Human Rights Commission Act 1986</li>
                        <li>Privacy Act 1988</li>
                        <li>Aged Care Quality and Safety Commission Act 2018</li>
                        <li>Aged Care Quality and Safety Commission Rules 2018 (Rules)</li>
                        <li>Aged Care Act 1997</li>
                    </ul>
                    <h2><span style="color: #e6bb73;">Principles that Inform our Policy</span></h2>
                    <p>All decision-making about our NDIS Support Coordination Procedure is conducted in accordance with the
                        principles of our NDIS Support Coordination Policy. The procedure outlines how interventions are to
                        be used and what reporting obligations must be followed.</p>
                    <p>Our approach seeks to assist NDIS plan participants to:</p>
                    <ul>
                        <li>understand the NDIS system</li>
                        <li>understand their NDIS approved plan</li>
                        <li>understand their NDIS funded supports and budgets</li>
                        <li>to involve and support the participant in using their NDIS funding</li>
                        <li>be accountable to clients and their family members, and other supports</li>
                        <li>comply with legislative and administrative requirements</li>
                        <li>respond to feedback and complaints, referring to the appropriate delegation where necessary.
                        </li>
                    </ul>
                    <h2><span style="color: #e6bb73;">Key Terms</span></h2>
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered mb-0" style="min-width: 760px;">
                            <tbody>
                                <tr>
                                    <td width="141"><strong>Term</strong></td>
                                    <td width="265"><strong>Meaning</strong></td>
                                    <td width="236"><strong>Source</strong></td>
                                </tr>
                                <tr>
                                    <td width="141">NDIA</td>
                                    <td width="265">National Disability Insurance Agency</td>
                                    <td width="236"><a
                                            href="https://www.ndiscommission.gov.au">https://www.ndiscommission.gov.au</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="141">NDIS</td>
                                    <td width="265">National Disability Insurance Scheme</td>
                                    <td width="236"><a
                                            href="https://www.ndiscommission.gov.au">https://www.ndiscommission.gov.au</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="141">NDIS Local Area Coordinator (LAC)</td>
                                    <td width="265">LACs gather data and information from people in their planning
                                        meetings
                                        and pass the information onto the NDIA to be turned into a plan.</td>
                                    <td width="236"><a
                                            href="https://www.ndiscommission.gov.au">https://www.ndiscommission.gov.au</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="141">NDIS Participant</td>
                                    <td width="265">A person who has been through the planning process and has an
                                        approved
                                        NDIS plan with funding allocated within.</td>
                                    <td width="236"><a
                                            href="https://www.ndiscommission.gov.au">https://www.ndiscommission.gov.au</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="141">Support Coordinator</td>
                                    <td width="265">A support coordinator assists NDIS participants to understand and use
                                        their NDIS plan.</td>
                                    <td width="236">LMS</td>
                                </tr>
                                <tr>
                                    <td width="141">Plan Manager</td>
                                    <td width="265">For Participants that are not self-managed, a plan manager assists
                                        with
                                        budgeting planning, invoicing and payment of supports.</td>
                                    <td width="236">LMS</td>
                                </tr>
                                <tr>
                                    <td width="141">Service Agreement</td>
                                    <td width="265">Required documentation for the engagement of supports.</td>
                                    <td width="236">LMS</td>
                                </tr>
                                <tr>
                                    <td width="141">Support Log</td>
                                    <td width="265">Required documentation for support coordinators to record their
                                        service
                                        hours</td>
                                    <td width="236">LMS</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <ul></ul>
                    <h2><span style="color: #e6bb73;">Links to other Policies and Documents</span></h2>
                    <ul>
                        <li>Conflict of Interest Policy and Procedure</li>
                        <li>Privacy and Confidentiality Policy and Procedure</li>
                        <li>Code of Conduct Policy and Procedure</li>
                        <li>Management of Care and Service Policy and Procedure</li>
                        <li>Customer Complaints Policy and Procedure</li>
                        <li>Information Management Policy and Procedure</li>
                        <li>Code of Ethics</li>
                    </ul>
                    <h3><span style="color: #fcb53b;">Forms:</span></h3>
                    <ul>
                        <li>NDIS Service Agreement</li>
                        <li>NDIS Participant Case Notes</li>
                        <li>NDIS Support Log</li>
                    </ul>
                    <h2><span style="color: #e6bb73;">Policy Created/Reviewed</span></h2>
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered mb-0" style="min-width: 760px;">
                            <tbody>
                                <tr>
                                    <td width="241"><strong>Policy Created/Reviewed</strong></td>
                                    <td width="241"><strong>Modifications</strong></td>
                                    <td width="160"><strong>Next Review Date</strong></td>
                                </tr>
                                <tr>
                                    <td width="241">Implemented 12th January 2023</td>
                                    <td width="241"></td>
                                    <td width="160">January 2024</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <ul></ul>
                    <h2><span style="color: #e6bb73;">Induction and Ongoing Training</span></h2>
                    <p>LMS requires that induction and ongoing training of all staff include the NDIS Support
                        Coordination Policy to enable staff to fulfil their roles effectively. In addition, staff must
                        complete LMS induction training session on the NDIS Insurance scheme, NDIS implementation
                        and NDIS administration and before commencing employment.</p>
                    <ul></ul>
                    <h2><span style="color: #e6bb73;">Monitoring, Evaluation and Review</span></h2>
                    <p>This policy will be reviewed annually or on the occurrence of any relevant legislative change.
                        Management of LMS will conduct reviews in consultation with the team at staff meetings.</p>
                    <ul></ul>
                    <h2><span style="color: #e6bb73;">NDIS Support Coordination Procedure</span></h2>
                    <ul></ul>
                    <h3><span style="color: #fcb53b;">The Allocated NDIS Support Coordinator:</span></h3>
                    <ul>
                        <li>Receives request for service via secure encrypted email.</li>
                        <li>Contacts NDIS participant as soon as possible (ideally within two days but recognise this is not
                            always practical).</li>
                        <li>Meets with the participant (ideally within five days but recognise this is not always
                            practical).</li>
                        <li>Explains the support coordination role.</li>
                        <li>Discusses the service agreement with the participant with regard to support coordination role.
                        </li>
                        <li>Explains conflict of interest in terms of support coordination role.</li>
                        <li>Explains the NDIS system and their plan, including the budgeted funding within the plan.</li>
                        <li>Assists participant to create a mygov account (if required) and log into the portal.</li>
                        <li>Creates service booking for support coordination.</li>
                        <li>Works with participant to identify what supports need to be implemented as a priority.</li>
                        <li>Communicates with other required supports to commence provision of service/support.</li>
                        <li>Follows up on service agreements and timeframes of support provision.</li>
                        <li>Completes Participant case notes, updating at each point of contact and activity.</li>
                        <li>Completes Support Log hours for each activity.</li>
                    </ul>
                    <h3><span style="color: #fcb53b;">All NDIS Support Coordinators are expected to:</span></h3>
                    <ul>
                        <li>Accept referrals and engage NDIS participants to complete service agreements.</li>
                        <li>Support participants to understand their NDIS plan and the funding allocations and supports
                            outlined.</li>
                        <li>Engage with participants and collaboratively implement the funded plan.</li>
                        <li>Provide assistance linking participants to appropriate providers to meet the needs identified in
                            their individually funded plans.</li>
                        <li>Coordinate a range of supports including formal, mainstream and funded providers and support
                            participant to complete service agreements where required.</li>
                        <li>Engage in formal and formal support networks.</li>
                        <li>Resolve points of conflict or crisis to develop customers capacity and resilience within their
                            own network, and community.</li>
                        <li>Develop intervention plans for implementation by support workers as required.</li>
                        <li>Advocate for the customer as needed or requested.</li>
                        <li>Maintain up to date participant records/case notes.</li>
                        <li>Provide regular feedback and reports to the NDIS and participate in the review of the plan as
                            required.</li>
                    </ul>
                    <h3><span style="color: #fcb53b;">Rights and responsibilities of Managers:</span></h3>
                    <p>Prior to employment or engagement, Management will ensure that all Support Coordination employees or
                        contractors have a:</p>
                    <ul>
                        <li>National Police Check</li>
                        <li>Working With Children Check (if working with children)</li>
                        <li>Worker Screening Check to ensure the safety and wellbeing of all participants.</li>
                    </ul>
                    <p>Management have the right to refuse employment or engagement if these requirements are not met in
                        full.</p>
                    <p>Management must examine participant complaints within ten business days, providing a response within
                        15 business days, in line with the LMS Customer Complaint Policy and procedure.</p>
                    <h3><span style="color: #fcb53b;">Key Contacts and External Organisations:</span></h3>
                    <p>The NDIS Commission Office:</p>
                    <p>Refer to the NDIS Commission Office in each state, available at:</p>
                    <ul>
                        <li>https://www.ndiscommission.gov.au/providers/your-stateterritory</li>
                    </ul>
                    <p>NDIS Local Area Coordinators (LAC) are found at:</p>
                    <ul>
                        <li>https://www.ndis.gov.au/contact/locations</li>
                    </ul>

                </div>

            </div>
        </div>
    </div>
@endsection
