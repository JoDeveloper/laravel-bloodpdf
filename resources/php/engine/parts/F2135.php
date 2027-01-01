<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2135 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = __loadI64($l0 + 16);
$l1 = $t0;
$t1 = __loadI64($l0 + 8);
$l2 = (int)(($l1 < -6917529027641081856));
$l3 = ($l2) ? ((__shru64($l1, 56)) & 31) : $t1;
$t2 = __loadI32($l0);
$l4 = ($l2) ? $l0 : $t2;
$l1 = 0;
$l2 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l0 = ($l4 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = ($l3 !== $l1);
if ($t3) { break 1; }
$l1 = $l3;
break 4;
} while (false);
$l1 = __add64($l1, 1);
do {
do {
do {
$t4 = __loadI328U($l0);
$l5 = $t4;
$t5 = ($l5 + 4294967256) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 3; }
} while (false);
$l0 = ($l2 + 1) & 0xFFFFFFFF;
$t6 = (__s32($l0) < __s32($l2));
if ($t6) { break 6; }
$l2 = $l0;
continue 4;
} while (false);
$l2 = ($l2 - ((int)((__s32($l2) > __s32(0))))) & 0xFFFFFFFF;
continue 3;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t7 = ($l5 !== 44);
if ($t7) { continue 1; }
$t8 = $l2;
if ($t8) { continue 1; }
break;
}
break;
}
$l1 = __add64($l1, -1);
} while (false);
$s0 = (int)(__ltu64($l1, $l3));
return $s0;
} while (false);
F45::run(1772133022, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
