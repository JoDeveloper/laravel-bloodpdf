<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1240 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$t0 = __loadF64($l1 + 8);
$l2 = $t0;
$l3 = (\floor((($l2 * (1.3333333333333333)) + (0.5)))) * (0.75);
__storeF64($l0 + 8, $l3);
$t1 = __loadF64($l1);
$l4 = $t1;
$l5 = (\floor((($l4 * (1.3333333333333333)) + (0.5)))) * (0.75);
__storeF64($l0, $l5);
$t2 = __loadF64($l1 + 24);
$l2 = ((\floor(((($l2 + $t2) * (1.3333333333333333)) + (0.5)))) * (0.75)) - $l3;
__storeF64($l0 + 24, (($l2 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.0) : $l2) : (0.0));
$t3 = __loadF64($l1 + 16);
$l2 = ((\floor(((($l4 + $t3) * (1.3333333333333333)) + (0.5)))) * (0.75)) - $l5;
__storeF64($l0 + 16, (($l2 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.0) : $l2) : (0.0));
}
}
