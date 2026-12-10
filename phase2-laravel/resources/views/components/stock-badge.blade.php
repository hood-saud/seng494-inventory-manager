@props(['quantity'])
<span @class(['badge','warning'=>$quantity<=5,'good'=>$quantity>5])>{{ $quantity }} {{ $quantity<=5?'· Low stock':'in stock' }}</span>