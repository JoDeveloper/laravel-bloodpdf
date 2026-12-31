<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2206 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l4 = __fdiv($l0, $l2);
$l5 = $l2 * $l4;
$t0 = $l0 - $l5;
$l0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & -134217728)))[1];
$l6 = $l2 - $l0;
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & -134217728)))[1];
$l8 = $l4 - $l7;
return $l4 + (__fdiv((($l1 + ($t0 - (($l6 * $l8) + (($l8 * $l0) + (($l6 * $l7) + (($l0 * $l7) - $l5)))))) - ($l4 * $l3)), $l2));
}
}
