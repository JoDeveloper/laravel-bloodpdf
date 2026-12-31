<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2129 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = $l3 & 255;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __sub64(1, $l5);
$l7 = __add64($l5, -1);
$l8 = 1;
$l9 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = !__ltu64($l9, $l2);
if ($t0) { break 3; }
$t1 = !__ltu64($l10, (__sub64($l2, $l9)));
if ($t1) { break 3; }
$l11 = __add64($l10, $l7);
$t2 = !__ltu64($l11, $l2);
if ($t2) { break 5; }
do {
$l12 = __add64($l9, $l10);
$t3 = __loadI328U((($l1 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = $t3 & 255;
$t4 = __loadI328U((($l1 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l13 = $t4;
$t5 = ((($l4) ? ((int)(($l3 > $l13))) : ((int)(($l3 < $l13)))) !== 1);
if ($t5) { break 1; }
$l8 = __add64($l12, $l6);
$l9 = $l12;
continue 3;
} while (false);
do {
$t6 = ($l3 !== $l13);
if ($t6) { break 1; }
$l3 = (int)(($l10 === $l8));
$l10 = ($l3) ? 1 : (__add64($l10, 1));
$l9 = __add64((($l3) ? $l8 : 0), $l9);
continue 2;
} while (false);
break;
}
break;
}
$l5 = __add64($l9, 1);
continue 2;
} while (false);
break;
}
__storeI64($l0 + 8, $l8);
__storeI64($l0, $l5);
return;
} while (false);
F41::run(723109961, 30);
throw new \RuntimeException('wasm trap: unreachable');
}
}
