<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F948 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = $l2 - $l3;
do {
do {
do {
$t0 = (($l0 & 1) === 0);
if ($t0) { break 1; }
do {
$t1 = (($l1 & 1) === 0);
if ($t1) { break 1; }
$l2 = (($l3 < (0.0))) ? (0.0) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : (((($l3 > (0.0))) ? $l3 : (0.0)) * (0.5)));
__storeF64($l4 + 24, $l2);
$l0 = 8;
break 3;
} while (false);
$l2 = 0.0;
$l0 = 24;
$t2 = __loadF64($l4 + 8);
$l3 = $l3 - $t2;
$t3 = ($l3 < (0.0));
if ($t3) { break 2; }
$t4 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807));
if ($t4) { break 2; }
$l2 = (($l3 > (0.0))) ? $l3 : (0.0);
break 2;
} while (false);
$t5 = (($l1 & 1) === 0);
if ($t5) { break 2; }
$l2 = 0.0;
$l0 = 8;
$t6 = __loadF64($l4 + 24);
$l3 = $l3 - $t6;
$t7 = ($l3 < (0.0));
if ($t7) { break 1; }
$t8 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807));
if ($t8) { break 1; }
$l2 = (($l3 > (0.0))) ? $l3 : (0.0);
} while (false);
__storeF64((($l4 + $l0) & 0xFFFFFFFF), $l2);
} while (false);
}
}
