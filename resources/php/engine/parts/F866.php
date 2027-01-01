<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F866 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = 0;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$t1 = (((int)(($l1 === 0))) === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l4 = 0;
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = __loadI328U((($l6 + 36) & 0xFFFFFFFF));
$l7 = ($l2 + $l5) & 0xFFFFFFFF;
$t3 = __loadI328U((($l7 + 36) & 0xFFFFFFFF));
$t4 = ($t2 !== $t3);
if ($t4) { break 2; }
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t5 != $t6);
if ($t7) { break 2; }
$t8 = F104::run(($l6 + 32) & 0xFFFFFFFF, ($l7 + 32) & 0xFFFFFFFF);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 2; }
$t10 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t11 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t12 = ($t10 != $t11);
if ($t12) { break 2; }
$t13 = __loadI328U((($l6 + 37) & 0xFFFFFFFF));
$t14 = __loadI328U((($l7 + 37) & 0xFFFFFFFF));
$t15 = ($t13 !== $t14);
if ($t15) { break 2; }
$t16 = __loadI328U((($l6 + 38) & 0xFFFFFFFF));
$t17 = __loadI328U((($l7 + 38) & 0xFFFFFFFF));
$t18 = ($t16 !== $t17);
if ($t18) { break 2; }
$t19 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$t20 = __loadF64((($l7 + 16) & 0xFFFFFFFF));
$t21 = ($t19 != $t20);
if ($t21) { break 2; }
$l5 = ($l5 + 40) & 0xFFFFFFFF;
$t22 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$t23 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$t24 = ($t22 == $t23);
if ($t24) { continue 1; }
break;
}
} while (false);
return $l4;
}
}
