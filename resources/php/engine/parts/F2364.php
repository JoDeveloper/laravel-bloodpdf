<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2364 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (((((namespace\f66($l1, 1230936)) & 1) === 0))) { goto B14; }
namespace\__store24($l3 + 152, 0, 3, 1053530);
F178::run(($l3 + 152) & 0xFFFFFFFF, $l2);
namespace\f179(($l3 + 152) & 0xFFFFFFFF, 1061163, 1, 3305467001);
namespace\f184($l1, ($l3 + 152) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 168));
$l5 = (namespace\__loadI64($l3 + 160));
$l1 = (namespace\__loadI32($l3 + 156));
$l6 = (namespace\__loadI32($l3 + 152));
goto B13;
B14:
if (((((namespace\f325($l1, 1230768)) & 1) === 0))) { goto B35; }
F1062::run(($l3 + 56) & 0xFFFFFFFF, $l1, 46);
namespace\__storeI64($l3 + 128, 0);
namespace\__storeI64($l3 + 136, 0);
namespace\__storeI64($l3 + 144, 0);
$l7 = (namespace\__loadI64($l3 + 72));
$l8 = (namespace\__loadI64($l3 + 64));
$l9 = (namespace\__loadI32($l3 + 56));
$l1 = $l9;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l4))) { goto B55; }
if ((($l4 === 0))) { goto B58; }
namespace\f95(($l3 + 128) & 0xFFFFFFFF, 46);
B58:
if (((((namespace\f66($l1, 1230936)) & 1) === 0))) { goto B54; }
namespace\__store24($l3 + 104, 0, 3, 1053530);
F178::run(($l3 + 104) & 0xFFFFFFFF, $l2);
namespace\f179(($l3 + 104) & 0xFFFFFFFF, 1061163, 1, 3305467001);
namespace\f184($l1, ($l3 + 104) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 120));
namespace\__storeI64($l3 + 96, $l5);
$l10 = (namespace\__loadI64($l3 + 104));
namespace\__storeI64($l3 + 80, $l10);
$l11 = (namespace\__loadI64($l3 + 112));
namespace\__storeI64($l3 + 88, $l11);
$l6 = (int)(($l5 < -6917529027641081856));
namespace\f94(($l3 + 128) & 0xFFFFFFFF, ($l6) ? (($l3 + 80) & 0xFFFFFFFF) : (($l10 & 0xFFFFFFFF)), ($l6) ? (((($l5 >> 56) & 255)) & 31) : $l11);
if ((((namespace\__loadI64($l3 + 96)) < 1))) { goto B53; }
namespace\f64(($l3 + 80) & 0xFFFFFFFF);
goto B53;
B55:
namespace\f315($l9, $l8, $l7);
$l9 = (namespace\__loadI32($l3 + 128));
$l4 = (namespace\__loadI64($l3 + 136));
F706::run(($l3 + 8) & 0xFFFFFFFF, (($l4 === 0)) ? 1299584 : $l9, $l4);
$l4 = (namespace\__loadI64($l3 + 24));
$l5 = (namespace\__loadI64($l3 + 16));
$l1 = (namespace\__loadI32($l3 + 12));
$l6 = (namespace\__loadI32($l3 + 8));
if ((((namespace\__loadI64($l3 + 144)) === 0))) { goto B13; }
namespace\f80($l9);
goto B13;
B54:
$t28 = namespace\__loadI32($l1);
$l5 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$l6 = (int)(($l5 < -6917529027641081856));
$t30 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
namespace\f94(($l3 + 128) & 0xFFFFFFFF, ($l6) ? $l1 : $t28, ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t30);
B53:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B35:
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 48, $l4);
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l1)));
if ((($l4 > 0))) { goto B130; }
if ((($l4 !== -5764607523034234880))) { goto B129; }
B130:
namespace\f115(($l3 + 32) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 48));
B129:
$l5 = (namespace\__loadI64($l3 + 40));
$l1 = (namespace\__loadI32($l3 + 36));
$l6 = (namespace\__loadI32($l3 + 32));
B13:
namespace\__storeI32($l0, $l6);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
