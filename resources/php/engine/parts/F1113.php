<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1113 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = 0;
$l5 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t0 = __ltu64($l4, $l5);
if ($t0) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l6 = __add64((__shru64((__sub64($l5, $l4)), 1)), $l4);
$t1 = !__ltu64($l6, $l2);
if ($t1) { break 2; }
do {
$l7 = ($l1 + (__mul32((($l6 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$t2 = __loadI32($l7);
$l8 = $t2;
$t3 = ($l3 >= $l8);
if ($t3) { break 1; }
$l5 = $l6;
continue 5;
} while (false);
$t4 = ($l3 > $l8);
if ($t4) { break 3; }
$t5 = __loadI3216U($l7 + 8);
__storeI3216($l0 + 8, $t5);
$t6 = __loadI32($l7 + 4);
__storeI32($l0 + 4, $t6);
$l3 = 1;
} while (false);
__storeI328($l0, $l3);
return;
} while (false);
F48::run(156310106, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = __add64($l6, 1);
continue 1;
}
}
}
