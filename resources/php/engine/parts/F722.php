<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F722 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = __loadI64($l1 + 40);
$l2 = $t0;
$l3 = __add64($l2, 1);
$l4 = ((__mul32((($l2 & 0xFFFFFFFF)), 104)) + 4294967276) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l3 !== 1);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = __loadI64($l0 + 4376);
$t3 = __loadI32($l1 + 32);
$t4 = __loadI32((($t3 + $l4) & 0xFFFFFFFF));
$l5 = $t4;
$t5 = !__ltu64($l5, $t2);
if ($t5) { break 2; }
$l4 = ($l4 + 4294967192) & 0xFFFFFFFF;
$l3 = __add64($l3, -1);
$t6 = __loadI32($l0 + 4368);
$t7 = __loadI328U((((($t6 + (__mul32($l5, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t8 = ($t7 === 2);
if ($t8) { continue 1; }
break;
}
$s0 = $l3;
return $s0;
} while (false);
F48::run(1600813224, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
