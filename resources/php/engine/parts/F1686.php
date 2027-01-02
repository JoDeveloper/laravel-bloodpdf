<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1686 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__zero24($l2 + 104);
namespace\__storeI64($l2 + 96, 0);
F285::run(($l2 + 248) & 0xFFFFFFFF, $l0, $l1, 1221816);
if ((((namespace\__loadI328U($l2 + 248)) === 0))) { goto B16; }
namespace\__storeI64($l2 + 296, (namespace\__loadI64($l2 + 272)));
namespace\__storeI64($l2 + 288, (namespace\__loadI64($l2 + 264)));
namespace\__storeI64($l2 + 280, (namespace\__loadI64($l2 + 256)));
namespace\f65(($l2 + 72) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 216, $l3);
namespace\__storeI64($l2 + 208, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l2 + 200, (namespace\__loadI64($l2 + 72)));
if ((((namespace\__loadI64($l2 + 296)) < 1))) { goto B34; }
namespace\f64(($l2 + 280) & 0xFFFFFFFF);
B34:
F284::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 200) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 144, $l4);
$l5 = (namespace\__loadI64($l2 + 56));
namespace\__storeI64($l2 + 136, $l5);
namespace\__storeI32($l2 + 132, (namespace\__loadI32($l2 + 52)));
$l6 = (namespace\__loadI32($l2 + 48));
namespace\__storeI32($l2 + 128, $l6);
if ((($l3 < 1))) { goto B52; }
namespace\f64(($l2 + 200) & 0xFFFFFFFF);
B52:
$l7 = 1;
$l8 = (int)(($l4 < -6917529027641081856));
if ((((($l8) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 5))) { goto B58; }
$l7 = (int)(((namespace\f21(($l8) ? (($l2 + 128) & 0xFFFFFFFF) : $l6, 1058296, 5)) !== 0));
B58:
if ((($l4 < 1))) { goto B65; }
namespace\f64(($l2 + 128) & 0xFFFFFFFF);
B65:
if ((($l7 === 0))) { goto B16; }
$l1 = 1;
goto B15;
B16:
if (((((F1677::run($l0, $l1, 1221864)) & 1) === 0))) { goto B77; }
if (((((F1684::run($l0, $l1)) & 1) === 0))) { goto B75; }
goto B76;
B77:
if (((((F1677::run($l0, $l1, 1244912)) & 1) === 0))) { goto B76; }
F285::run(($l2 + 96) & 0xFFFFFFFF, $l0, $l1, 1247072);
if (((namespace\__loadI328U($l2 + 96)))) { goto B91; }
$l4 = 0;
$l3 = 4;
$l7 = 0;
$l6 = 1050546;
goto B90;
B91:
$l4 = (namespace\__loadI64($l2 + 120));
$l3 = (namespace\__loadI64($l2 + 112));
$l7 = (namespace\__loadI32($l2 + 108));
$l6 = (namespace\__loadI32($l2 + 104));
B90:
namespace\__storeI64($l2 + 184, $l3);
namespace\__storeI32($l2 + 180, $l7);
namespace\__storeI32($l2 + 176, $l6);
namespace\__storeI64($l2 + 192, $l4);
namespace\f65(($l2 + 24) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 168, $l3);
namespace\__storeI64($l2 + 160, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l2 + 24)));
if ((($l4 < 1))) { goto B122; }
namespace\f64(($l2 + 176) & 0xFFFFFFFF);
B122:
F284::run($l2, ($l2 + 152) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 240, $l4);
$l5 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l2 + 232, $l5);
namespace\__storeI64($l2 + 224, (namespace\__loadI64($l2)));
if ((($l3 < 1))) { goto B136; }
namespace\f64(($l2 + 152) & 0xFFFFFFFF);
B136:
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0))) { goto B142; }
if ((($l4 < 1))) { goto B141; }
namespace\f64(($l2 + 224) & 0xFFFFFFFF);
goto B141;
B142:
$l7 = (namespace\f341(1221984, ($l2 + 224) & 0xFFFFFFFF));
if ((($l4 < 1))) { goto B152; }
namespace\f64(($l2 + 224) & 0xFFFFFFFF);
B152:
if (((($l7 & 1) === 0))) { goto B76; }
B141:
if (((((F1684::run($l0, $l1)) & 1) === 0))) { goto B75; }
B76:
$l1 = 0;
goto B15;
B75:
$l1 = (F1019::run($l0, $l1, 1221840)) ^ 1;
B15:
$__bloodpdfEngineG0 = ($l2 + 304) & 0xFFFFFFFF;
return $l1;
}
}
