<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1043 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l1 < -6917529027641081856));
$l1 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
$t2 = ($l1 !== 0);
if ($t2) { break 1; }
$l3 = 4294967295;
break 2;
} while (false);
$l3 = 4294967295;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l2) ? $l0 : $t3;
$t4 = __loadI648U($l4);
$t5 = __loadI648U((($l4 + ((((($l1 >> 1) & 9223372036854775807)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = __loadI648U((((($l4 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l5 = __add64((__add64((__add64(((\is_int($v64 = $l1 * 67) ? $v64 : __mul64($l1, 67))), $t4)), ((\is_int($v64 = $t5 * 31) ? $v64 : __mul64($t5, 31))))), ((\is_int($v64 = $t6 * 7) ? $v64 : __mul64($t6, 7))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l5 & 511;
$l0 = ($l5 & 0xFFFFFFFF);
$l2 = ($l0 << (1 & 31)) & 0xFFFFFFFF;
$t7 = __loadI3216U((($l2 + 1242200) & 0xFFFFFFFF));
$l6 = $t7;
$t8 = ($l6 === 0);
if ($t8) { break 2; }
do {
do {
$t9 = __loadI648U((($l0 + 1243224) & 0xFFFFFFFF));
$t10 = ($l1 !== $t9);
if ($t10) { break 1; }
$t11 = __loadI3216U((($l2 + 1241176) & 0xFFFFFFFF));
$l0 = $t11;
$t12 = !__ltu64(((\is_int($v64 = $l1 + $l0) ? $v64 : __add64($l1, $l0))), 2699);
if ($t12) { break 2; }
$t13 = F867::run(($l0 + 1081569) & 0xFFFFFFFF, $l1, $l4, $l1);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 1; }
$s0 = ($l6 + 4294967295) & 0xFFFFFFFF;
return $s0;
} while (false);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 2;
} while (false);
break;
}
F48::run(1389916400, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l3;
}
}
