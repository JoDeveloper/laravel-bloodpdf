<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1931 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$t0 = __loadF64($l1 + 8);
__storeF64($l0 + 8, $t0 - $l2);
$t1 = __loadF64($l1);
__storeF64($l0, $t1 - $l2);
$l3 = $l2 + $l2;
$t2 = __loadF64($l1 + 24);
$l2 = $l3 + $t2;
__storeF64($l0 + 24, (($l2 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.0) : $l2) : (0.0));
$t3 = __loadF64($l1 + 16);
$l2 = $l3 + $t3;
__storeF64($l0 + 16, (($l2 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.0) : $l2) : (0.0));
}
}
