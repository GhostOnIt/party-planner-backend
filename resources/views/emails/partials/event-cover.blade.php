@if(!empty($eventCoverEmbedded))
<div style="margin:0 0 24px; text-align:center;">
  <img src="{{ $message->embedData($eventCoverEmbedded['binary'], $eventCoverEmbedded['filename'], $eventCoverEmbedded['mime']) }}" alt="Couverture de {{ $event->title }}" width="570" style="display:block; width:100%; max-width:570px; height:auto; border:0; border-radius:8px; margin:0 auto;" />
</div>

@endif
