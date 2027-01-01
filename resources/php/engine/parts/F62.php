<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F62 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 120) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 136));
namespace\__storeI64($l2 + 232, $l3);
$l4 = (namespace\__loadI64($l2 + 128));
namespace\__storeI64($l2 + 224, $l4);
$l1 = (namespace\__loadI32($l2 + 124));
namespace\__storeI32($l2 + 220, $l1);
$l5 = (namespace\__loadI32($l2 + 120));
namespace\__storeI32($l2 + 216, $l5);
$l6 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if (((((namespace\f66(($l2 + 216) & 0xFFFFFFFF, 1216928)) & 1) === 0))) { goto B24; }
namespace\f67(($l2 + 24) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 5, $l6);
$l6 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 208, $l6);
namespace\__storeI64($l2 + 200, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l2 + 192, (namespace\__loadI64($l2 + 24)));
if ((((namespace\__loadI64($l2 + 232)) < 1))) { goto B36; }
namespace\f64(($l2 + 216) & 0xFFFFFFFF);
B36:
namespace\f65($l2, ($l2 + 192) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 16));
$l4 = (namespace\__loadI64($l2 + 8));
$l1 = (namespace\__loadI32($l2 + 4));
$l5 = (namespace\__loadI32($l2));
if ((($l6 < 1))) { goto B23; }
namespace\f64(($l2 + 192) & 0xFFFFFFFF);
goto B23;
B24:
if (((($l6 ^ \PHP_INT_MIN) < (7 ^ \PHP_INT_MIN)))) { goto B23; }
if (((((namespace\f66(($l2 + 216) & 0xFFFFFFFF, 1216904)) & 1) === 0))) { goto B23; }
namespace\f67(($l2 + 96) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 2, 7);
$l3 = (namespace\__loadI64($l2 + 112));
namespace\__storeI64($l2 + 160, $l3);
$l4 = (namespace\__loadI64($l2 + 104));
namespace\__storeI64($l2 + 152, $l4);
namespace\__storeI32($l2 + 148, (namespace\__loadI32($l2 + 100)));
$l5 = (namespace\__loadI32($l2 + 96));
namespace\__storeI32($l2 + 144, $l5);
$l1 = 0;
$l7 = (int)(($l3 < -6917529027641081856));
if ((((($l7) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 5))) { goto B74; }
$l1 = (int)(((namespace\f21(($l7) ? (($l2 + 144) & 0xFFFFFFFF) : $l5, 1093572, 5)) === 0));
B74:
if ((($l3 < 1))) { goto B81; }
namespace\f64(($l2 + 144) & 0xFFFFFFFF);
B81:
$l3 = (namespace\__loadI64($l2 + 232));
$l4 = (namespace\__loadI64($l2 + 224));
if (($l1)) { goto B90; }
$l1 = (namespace\__loadI32($l2 + 220));
$l5 = (namespace\__loadI32($l2 + 216));
goto B23;
B90:
namespace\f67(($l2 + 72) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 7, (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4);
$l6 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 184, $l6);
namespace\__storeI64($l2 + 176, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l2 + 168, (namespace\__loadI64($l2 + 72)));
if ((((namespace\__loadI64($l2 + 232)) < 1))) { goto B107; }
namespace\f64(($l2 + 216) & 0xFFFFFFFF);
B107:
namespace\f65(($l2 + 48) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 64));
$l4 = (namespace\__loadI64($l2 + 56));
$l1 = (namespace\__loadI32($l2 + 52));
$l5 = (namespace\__loadI32($l2 + 48));
if ((($l6 < 1))) { goto B23; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
B23:
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI32($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 240) & 0xFFFFFFFF;
}
}
