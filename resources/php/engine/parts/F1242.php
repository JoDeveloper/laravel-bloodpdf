<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1242 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$t0 = __loadF64($l1 + 8);
$t1 = __loadF64($l2);
$l3 = $t1;
__storeF64($l0 + 8, $t0 + $l3);
$t2 = __loadF64($l1);
$t3 = __loadF64($l2 + 24);
$l4 = $t3;
__storeF64($l0, $t2 + $l4);
$t4 = __loadF64($l1 + 24);
$t5 = __loadF64($l2 + 16);
$l3 = ($t4 - $l3) - $t5;
__storeF64($l0 + 24, (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
$t6 = __loadF64($l1 + 16);
$t7 = __loadF64($l2 + 8);
$l3 = ($t6 - $l4) - $t7;
__storeF64($l0 + 16, (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
}
}
