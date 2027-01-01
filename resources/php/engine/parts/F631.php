<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F631 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (F403::run($l3));
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
if ((($l2 === 0))) { goto B11; }
namespace\f78(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 2157428637);
$l7 = (namespace\__loadI64($l4 + 40));
$l6 = (namespace\__loadI32($l4 + 24));
namespace\f78($l4, 0, 0, 0, 8, $l2, 0, 2157428637);
$l8 = (namespace\__loadI32($l4));
$l9 = (namespace\__loadI64($l4 + 16));
B11:
$l5 = $l5 * (0.45);
namespace\__store24($l4 + 72, $l7, 0, $l6);
namespace\__store24($l4 + 48, $l9, 0, $l8);
$l6 = ($l3 + 2144) & 0xFFFFFFFF;
$l3 = ($l3 + 1304) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B36; }
$t7 = namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF));
F948::run(($l4 + 72) & 0xFFFFFFFF, $t7);
$t8 = F604::run($l1, $l3, $l6, $l5);
F948::run(($l4 + 48) & 0xFFFFFFFF, $t8);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
B36:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l4 + 64)));
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
