<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F704 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 1.0;
do {
$t0 = F319::run(1.0, $l1);
$l0 = __fdiv($l0, $t0);
$t1 = ($l0 <= (0.0));
if ($t1) { break 1; }
do {
do {
$l4 = \unpack('q', \pack('e', $l0))[1];
$t2 = __ltu64(-9218868437227405312, (__add64($l4, -9218868437227405312)));
if ($t2) { break 1; }
$t3 = (($l4 > -1)) ? $l0 : (NAN);
$l4 = $l4 & 9223372036854775807;
$l3 = (__ltu64(9218868437227405312, $l4)) ? $l0 : ((($l4 === 0)) ? (-INF) : $t3);
break 2;
} while (false);
F706::run(($l2 + 8) & 0xFFFFFFFF, $l0);
$t4 = __loadF64($l2 + 8);
$l3 = $t4;
$l1 = $l3 * (0.30102999566361177);
$t5 = __loadF64($l2 + 16);
$l5 = $t5;
$l6 = $l5 * (0.4342944818781689);
$l7 = $l1 + $l6;
$t6 = __loadF64($l2 + 24);
$l8 = $t6;
$l3 = $l7 + ((($l8 * (0.4342944818781689)) + (($l3 * (3.694239077158931E-13)) + (($l8 + $l5) * (2.5082946711645275E-11)))) + ($l6 + ($l1 - $l7)));
} while (false);
$t7 = F707::run(10.0, \floor($l3));
$l3 = $t7;
$l0 = __fdiv($l0, $l3);
$t8 = ($l0 <= (1.0));
if ($t8) { break 1; }
do {
$t9 = (((int)(($l0 <= (2.0)))) === 0);
if ($t9) { break 1; }
$l3 = $l3 + $l3;
break 2;
} while (false);
do {
$t10 = (((int)(($l0 <= (2.5)))) === 0);
if ($t10) { break 1; }
$l3 = $l3 * (2.5);
break 2;
} while (false);
$l3 = $l3 * ((($l0 <= (5.0))) ? (5.0) : (10.0));
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
}
}
