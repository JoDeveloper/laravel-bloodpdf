<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2403 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 0;
$l4 = $l0;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l2 !== $l3);
if ($t0) { break 1; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1 = __ltu64(1, $l5);
if ($t1) { break 1; }
$t2 = __ltu64($l3, $l2);
if ($t2) { break 2; }
} while (false);
return;
} while (false);
do {
$t3 = ($l1 === $l3);
if ($t3) { break 1; }
do {
$t4 = __loadI32($l0);
$t5 = $t4;
if ($t5) { break 1; }
__storeI32($l0, 1);
$l5 = __add64($l5, 1);
} while (false);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 2;
} while (false);
break;
}
F48::run(686485517, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t6 = ($l1 === $l3);
if ($t6) { break 1; }
$l3 = __add64($l3, 1);
$t7 = __loadI32($l4);
$l5 = __add64($l5, (((int)(($t7 !== 0)))));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(686485517, 8);
throw new \RuntimeException('wasm trap: unreachable');
}
}
