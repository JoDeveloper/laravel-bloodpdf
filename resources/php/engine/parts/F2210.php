<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2210 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l0))[1]) & -134217728)))[1];
$l3 = $l2 * $l2;
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) & -134217728)))[1];
$l5 = $l4 * $l4;
$l6 = $l3 + $l5;
$l2 = ((($l0 - $l2) * ($l0 + $l2)) + (($l1 - $l4) * ($l1 + $l4))) + ($l5 + ($l3 - $l6));
$l1 = sqrt(($l6 + $l2));
$l0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) & -134217728)))[1];
return $l1 + (__fdiv((($l2 + ($l6 - ($l0 * $l0))) - (($l1 - $l0) * ($l1 + $l0))), ($l1 + $l1)));
}
}
