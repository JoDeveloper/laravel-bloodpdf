<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1342 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1343::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
do {
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !__ltu64(((($l1 + 4294967282) & 0xFFFFFFFF)), $t1);
if ($t2) { break 1; }
if (($addr = $l3 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
$l4 = ($l1) ? ((float)$l1) : (1000.0);
$l5 = $l2;
do {
$t4 = ($l2 <= (0.0));
if ($t4) { break 1; }
$l5 = (__fdiv((\floor((($l2 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l5 = $l5 * (1.3333333333333333);
$t5 = __loadI3216S($l3 + 22);
$t6 = F1344::run($l5, (float)($t5 >= 0x80000000 ? $t5 - 0x100000000 : $t5), $l4);
$t7 = __loadI3216S($l3 + 24);
$t8 = F1344::run($l5, -((float)($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7)), $l4);
$t9 = __loadI3216S($l3 + 26);
$t10 = F1344::run($l5, (float)($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9), $l4);
$l4 = (($t6 + $t8) + $t10) * (0.75);
$l4 = (($l4 > (0.0))) ? $l4 : ($l2 * (1.2));
break 2;
} while (false);
$t11 = __loadI3216S($l3 + 22);
$t12 = __loadI3216S($l3 + 24);
$t13 = __loadI3216S($l3 + 26);
$l4 = $l2 * (__fdiv(((((float)($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11)) - ((float)($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12))) + ((float)($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13))), (1000.0)));
$l2 = $l2 * (1.2);
$t14 = ($l4 > $l2);
if ($t14) { break 1; }
$t15 = ($l2 != $l2);
if ($t15) { break 1; }
do {
$t16 = ($l4 == $l2);
if ($t16) { break 1; }
$l4 = $l2;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l4;
}
}
