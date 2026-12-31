<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F881 {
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
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = __ltu64($l4, $l5);
if ($t0) { break 1; }
$l4 = 0;
$l6 = 0;
break 3;
} while (false);
$l6 = __add64((__shru64((__sub64($l5, $l4)), 1)), $l4);
$t1 = !__ltu64($l6, $l2);
if ($t1) { break 3; }
do {
$l7 = ($l1 + (__mul32((($l6 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$t2 = __loadI32($l7);
$l8 = $t2;
$t3 = ($l3 >= $l8);
if ($t3) { break 1; }
$l5 = $l6;
continue 2;
} while (false);
do {
$t4 = ($l3 <= $l8);
if ($t4) { break 1; }
$l4 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
$t5 = __loadI6432U($l7 + 4);
$l4 = ($t5 << (32 & 63)) | 1;
$t6 = __loadI6416U($l7 + 8);
$l6 = $t6;
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l4);
return;
} while (false);
F41::run(156310106, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
