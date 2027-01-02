<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1362 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F961::run(($l6 + 8) & 0xFFFFFFFF, $l2, $l3, $l4, $l5);
$l3 = (namespace\__loadF64($l6 + 16));
$l7 = (namespace\__loadF64($l6 + 8));
if ((($l7 != (0.0)))) { goto B14; }
if ((($l3 == (0.0)))) { goto B13; }
B14:
$l8 = (namespace\__loadI64($l0 + 8));
$l9 = (\is_int($v64 = $l8 - $l1) ? $v64 : namespace\__sub64($l8, $l1));
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? 0 : $l9;
$l5 = namespace\__mul32((($l1 & 0xFFFFFFFF)), 352);
$l1 = (namespace\__loadI64($l0 + 16));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B13; }
$l10 = (namespace\__loadI32($l0));
$t8 = namespace\__loadF64((((($l10 + $l5) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF));
$l4 = $l7 + $t8;
if ((($l1 !== 0))) { goto B37; }
namespace\__store24($l6 + 264, 0, $l8, $l10);
F1248::run(($l6 + 264) & 0xFFFFFFFF, $l8, $l8, 2959237383);
$l10 = (namespace\__loadI32($l6 + 264));
$l8 = (namespace\__loadI64($l6 + 272));
$l1 = (namespace\__loadI64($l6 + 280));
namespace\__store24($l0, $l1, $l8, $l10);
B37:
$l2 = ($l10 + $l5) & 0xFFFFFFFF;
namespace\__storeF64((($l2 + 296) & 0xFFFFFFFF), $l4);
$l11 = ($l2 + 304) & 0xFFFFFFFF;
$t13 = namespace\__loadF64($l11);
namespace\__storeF64($l11, $l3 + $t13);
if ((((namespace\__loadI328U($l2)) !== 6))) { goto B61; }
$t16 = namespace\__loadI32((($l2 + 8) & 0xFFFFFFFF));
F163::run(($l6 + 24) & 0xFFFFFFFF, $t16);
$t17 = namespace\__loadF64($l6 + 232);
namespace\__storeF64($l6 + 232, $l7 + $t17);
$t18 = namespace\__loadF64($l6 + 240);
namespace\__storeF64($l6 + 240, $l3 + $t18);
$l11 = (F1256::run(($l6 + 24) & 0xFFFFFFFF));
if (((((int)(($l1 === 0))) === 0))) { goto B73; }
namespace\__store24($l6 + 264, 0, $l8, $l10);
F1248::run(($l6 + 264) & 0xFFFFFFFF, $l8, $l8, 2959237383);
$l10 = (namespace\__loadI32($l6 + 264));
$l8 = (namespace\__loadI64($l6 + 272));
$l1 = (namespace\__loadI64($l6 + 280));
namespace\__store24($l0, $l1, $l8, $l10);
B73:
$l2 = ($l10 + $l5) & 0xFFFFFFFF;
$l10 = (namespace\__loadI328U($l2));
if ((($l10 > 7))) { goto B93; }
if ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 180)) { goto B92; }
B93:
F1249::run($l2);
B92:
namespace\__storeI328($l2, 6);
namespace\__storeI32((($l2 + 8) & 0xFFFFFFFF), $l11);
B61:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l5 = ($l5 + 352) & 0xFFFFFFFF;
continue 1;
}
B13:
$__bloodpdfEngineG0 = ($l6 + 288) & 0xFFFFFFFF;
}
}
