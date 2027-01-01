<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1951 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
if (($addr = $l3 + 228) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$l4 = ($l3 + 96) & 0xFFFFFFFF;
$l5 = 0;
$l6 = 16;
$l7 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l6 === 0);
if ($t2) { break 3; }
$t3 = F2415::run($l0, $l1, $l2);
$l8 = $t3 | (($l8 << (1 & 31)) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
$l10 = ($l4 + 4) & 0xFFFFFFFF;
$l4 = $l10;
$t5 = (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < __s32(0));
if ($t5) { continue 1; }
$l4 = $l10;
$t6 = (($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) > ($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9));
if ($t6) { continue 1; }
break;
}
do {
do {
$l9 = ($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t7 = __loadI32((($l9 + 24) & 0xFFFFFFFF));
$l4 = $t7;
$t8 = (int)((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < ($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4)));
$l4 = ($l8 - $l4) & 0xFFFFFFFF;
$l8 = (int)((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0)));
$t9 = ($t8 !== $l8);
if ($t9) { break 1; }
$t10 = __loadI32((($l9 + 160) & 0xFFFFFFFF));
$l9 = $t10;
$l4 = ($l9 + $l4) & 0xFFFFFFFF;
$t11 = ($l8 !== ((int)((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < ($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9)))));
if ($t11) { break 2; }
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = !__ltu64((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4)), $t12);
if ($t13) { break 3; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = __loadI328U((($t14 + $l4) & 0xFFFFFFFF));
$s0 = $t15;
return $s0;
} while (false);
F45::run(1614734998, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1614734998, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
return $l5;
}
}
