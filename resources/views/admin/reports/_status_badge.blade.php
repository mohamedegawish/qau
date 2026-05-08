@if($status === 'approved')
    <span style="background: #D1FAE5; color: #065F46; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 600;">Approved</span>
@elseif($status === 'under_review')
    <span style="background: #FEF3C7; color: #92400E; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 600;">Under Review</span>
@elseif($status === 'rejected')
    <span style="background: #FEE2E2; color: #991B1B; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 600;">Rejected</span>
@else
    <span style="background: #F3F4F6; color: #6B7280; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 600;">Draft</span>
@endif
