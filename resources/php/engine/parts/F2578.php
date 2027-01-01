<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2578 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = __loadI64($l2);
$l3 = $t0;
$t1 = !__ltu64($l3, $l1);
if ($t1) { break 1; }
__storeI64($l2, __add64($l3, 1));
$l0 = ($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t2 = __loadI328U($l0);
$t3 = __loadI648U(((($t2 & 127) + 1249212) & 0xFFFFFFFF));
$l4 = $t3;
$l5 = __shru64($l4, 1);
do {
$t4 = (($l4 & 1) === 0);
if ($t4) { break 1; }
$l6 = __add64($l1, -1);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = 5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l6 === $l3);
if ($t5) { break 4; }
__storeI64($l2, __add64($l3, 2));
$l3 = __add64($l3, 1);
$t6 = __loadI328U($l0);
$t7 = __loadI648U(((($t6 & 127) + 1249212) & 0xFFFFFFFF));
$l4 = $t7;
$l5 = ((__shru64($l4, 1)) << ($l1 & 63)) | $l5;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = __add64($l1, 5);
$t8 = (((int)((($l4 & 1) === 0))) === 0);
if ($t8) { continue 1; }
break;
}
} while (false);
$s0 = $l5;
return $s0;
} while (false);
F48::run(1512518941, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1512518941, 40);
throw new \RuntimeException('wasm trap: unreachable');
}
}
