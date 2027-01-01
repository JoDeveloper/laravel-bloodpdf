<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F411 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (F403::run($l3));
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = (int)(($l2 === 0));
if (($l12)) { goto B20; }
namespace\f78(($l4 + 128) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 626899159);
$l9 = (namespace\__loadI64($l4 + 144));
$l8 = (namespace\__loadI32($l4 + 128));
namespace\f78(($l4 + 104) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 626899159);
$l10 = (namespace\__loadI32($l4 + 104));
$l11 = (namespace\__loadI64($l4 + 120));
B20:
namespace\__store24($l4 + 200, $l9, 0, $l8);
namespace\__store24($l4 + 176, $l11, 0, $l10);
$l13 = 0;
$l9 = 0;
$l14 = 0;
$l11 = 0;
$l15 = 0;
$l16 = 0;
if (($l12)) { goto B49; }
namespace\f78(($l4 + 80) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 626899159);
$l6 = (namespace\__loadI64($l4 + 96));
$l7 = (namespace\__loadI32($l4 + 80));
namespace\f78(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 1, $l2, 0, 626899159);
$l11 = (namespace\__loadI64($l4 + 72));
$l14 = (namespace\__loadI32($l4 + 56));
namespace\f78(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 1, $l2, 0, 626899159);
$l9 = (namespace\__loadI64($l4 + 48));
$l13 = (namespace\__loadI32($l4 + 32));
namespace\f78(($l4 + 8) & 0xFFFFFFFF, 0, 0, 0, 1, $l2, 0, 626899159);
$l16 = (namespace\__loadI32($l4 + 8));
$l15 = (namespace\__loadI64($l4 + 24));
B49:
$l17 = $l5 * (0.45);
namespace\__storeI64($l4 + 168, $l6);
namespace\__storeI64($l4 + 160, 0);
$l8 = 0;
namespace\__storeI32($l4 + 156, 0);
namespace\__storeI32($l4 + 152, $l7);
$l18 = ($l3 + 2144) & 0xFFFFFFFF;
$l7 = ($l3 + 1304) & 0xFFFFFFFF;
$l6 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B83; }
$t16 = namespace\__loadI64($l3 + 1568);
$l12 = (namespace\__loadI32((($l1 + 84) & 0xFFFFFFFF)));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B82; }
$l19 = (namespace\__loadI32($l3 + 1560));
$l5 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
F948::run(($l4 + 200) & 0xFFFFFFFF, $l5);
$t21 = namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF));
F948::run(($l4 + 176) & 0xFFFFFFFF, $l5 + $t21);
$t22 = F604::run($l1, $l7, $l18, $l17);
F948::run(($l4 + 152) & 0xFFFFFFFF, $t22);
$l10 = 0;
$t23 = F562::run($l1, $l7, 0);
namespace\__storeI328((($l14 + $l8) & 0xFFFFFFFF), $t23 & 255);
$t24 = F563::run($l1, $l7, 0);
namespace\__storeI328((($l13 + $l8) & 0xFFFFFFFF), $t24 & 255);
$l12 = ($l19 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l12 + 3036)) & 6) === 2))) { goto B107; }
$l10 = (int)(((namespace\__loadI328U($l12 + 3087)) === 0));
B107:
namespace\__storeI328((($l16 + $l8) & 0xFFFFFFFF), $l10);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
B83:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 216)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 208)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 200)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l4 + 176)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l4 + 184)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l4 + 192)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l4 + 152)));
namespace\__storeI64($l0 + 56, (namespace\__loadI64($l4 + 160)));
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l4 + 168)));
namespace\__store24($l0 + 120, $l15, $l2, $l16);
namespace\__store24($l0 + 96, $l9, $l2, $l13);
namespace\__store24($l0 + 72, $l11, $l2, $l14);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return;
B82:
namespace\f48(313449579, 35);
namespace\__trap();
}
}
