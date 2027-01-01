<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2403 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l11 = ($__bloodpdfEngineG0 - 15792) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
namespace\f65(($l11 + 48) & 0xFFFFFFFF, $l6);
$l12 = (namespace\__loadI64($l11 + 64));
namespace\__storeI64($l11 + 15784, $l12);
namespace\__storeI64($l11 + 15776, (namespace\__loadI64($l11 + 56)));
namespace\__storeI64($l11 + 15768, (namespace\__loadI64($l11 + 48)));
if (((((F299::run(($l11 + 15768) & 0xFFFFFFFF, 1235592)) & 1) === 0))) { goto B14; }
if ((($l12 < 1))) { goto B18; }
namespace\f64(($l11 + 15768) & 0xFFFFFFFF);
B18:
F2399::run($l2, $l1, $l3, $l4, $l10);
namespace\__copy($__bloodpdfEngineM, ($l11 + 3200) & 0xFFFFFFFF, $l2, 3136);
F2405::run(($l11 + 3200) & 0xFFFFFFFF, $l2);
if (((namespace\__loadI328U($l11 + 3200)))) { goto B27; }
F983::run(($l11 + 6336) & 0xFFFFFFFF, $l1);
goto B26;
B27:
namespace\__copy($__bloodpdfEngineM, ($l11 + 6336) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 6336) & 0xFFFFFFFF);
B26:
namespace\__copy($__bloodpdfEngineM, ($l11 + 12640) & 0xFFFFFFFF, ($l11 + 6336) & 0xFFFFFFFF, 3128);
$t8 = namespace\__loadI328U($l0 + 3104);
$t9 = namespace\__loadI328U($l0 + 3054);
F2387::run($l11, $l5, $t8, $t9);
$l12 = (namespace\__loadI64($l11 + 16));
namespace\__storeI64($l11 + 12632, $l12);
$l4 = (namespace\__loadI64($l11 + 8));
namespace\__storeI64($l11 + 12624, $l4);
namespace\__storeI32($l11 + 12620, (namespace\__loadI32($l11 + 4)));
$l10 = (namespace\__loadI32($l11));
namespace\__storeI32($l11 + 12616, $l10);
$l2 = (int)(($l12 < -6917529027641081856));
if ((((($l2) ? (((($l12 >> 56) & 255)) & 31) : $l4) !== 3))) { goto B52; }
if (((namespace\f21(($l2) ? (($l11 + 12616) & 0xFFFFFFFF) : $l10, 1055687, 3)))) { goto B52; }
if ((($l12 < 1))) { goto B59; }
namespace\f64(($l11 + 12616) & 0xFFFFFFFF);
B59:
$l10 = (namespace\__loadI3216U($l0 + 3104));
$l2 = (namespace\__loadI328U($l0 + 3106));
namespace\__copy($__bloodpdfEngineM, ($l11 + 72) & 0xFFFFFFFF, ($l11 + 6336) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 72) & 0xFFFFFFFF);
namespace\f865(($l11 + 6336) & 0xFFFFFFFF);
namespace\f865($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l11 + 72) & 0xFFFFFFFF, 3128);
namespace\__storeI328($l0 + 3106, $l2);
namespace\__storeI3216($l0 + 3104, $l10);
goto B13;
B52:
F2406::run($l0, ($l11 + 12640) & 0xFFFFFFFF, ($l11 + 12616) & 0xFFFFFFFF);
if ((($l12 < 1))) { goto B78; }
namespace\f64(($l11 + 12616) & 0xFFFFFFFF);
B78:
namespace\f865(($l11 + 12640) & 0xFFFFFFFF);
goto B13;
B14:
$l2 = (F299::run(($l11 + 15768) & 0xFFFFFFFF, 1235544));
if ((($l12 < 1))) { goto B88; }
namespace\f64(($l11 + 15768) & 0xFFFFFFFF);
B88:
if (((($l2 & 1) === 0))) { goto B93; }
$t24 = namespace\__loadF64($l10 + 8);
$t25 = namespace\__loadF64($l10 + 72);
$t26 = namespace\__loadF64($l10 + 16);
$t27 = namespace\__loadF64($l10 + 24);
F2401::run(($l11 + 9488) & 0xFFFFFFFF, $l1, $l3, $l4, $t24, $t25, $t26, $t27, 0, $l7, $l8);
$t28 = namespace\__loadI328U($l0 + 3104);
$t29 = namespace\__loadI328U($l0 + 3054);
F2387::run(($l11 + 24) & 0xFFFFFFFF, $l5, $t28, $t29);
$l12 = (namespace\__loadI64($l11 + 40));
namespace\__storeI64($l11 + 9480, $l12);
$l4 = (namespace\__loadI64($l11 + 32));
namespace\__storeI64($l11 + 9472, $l4);
namespace\__storeI32($l11 + 9468, (namespace\__loadI32($l11 + 28)));
$l10 = (namespace\__loadI32($l11 + 24));
namespace\__storeI32($l11 + 9464, $l10);
$l2 = (int)(($l12 < -6917529027641081856));
if ((((($l2) ? (((($l12 >> 56) & 255)) & 31) : $l4) !== 3))) { goto B115; }
if (((namespace\f21(($l2) ? (($l11 + 9464) & 0xFFFFFFFF) : $l10, 1055687, 3)))) { goto B115; }
if ((($l12 < 1))) { goto B122; }
namespace\f64(($l11 + 9464) & 0xFFFFFFFF);
B122:
$l10 = (namespace\__loadI3216U($l0 + 3104));
$l2 = (namespace\__loadI328U($l0 + 3106));
namespace\__copy($__bloodpdfEngineM, ($l11 + 72) & 0xFFFFFFFF, ($l11 + 9488) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 72) & 0xFFFFFFFF);
namespace\f865(($l11 + 9488) & 0xFFFFFFFF);
namespace\f865($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l11 + 72) & 0xFFFFFFFF, 3128);
namespace\__storeI328($l0 + 3106, $l2);
namespace\__storeI3216($l0 + 3104, $l10);
goto B13;
B115:
F2406::run($l0, ($l11 + 9488) & 0xFFFFFFFF, ($l11 + 9464) & 0xFFFFFFFF);
if ((($l12 < 1))) { goto B141; }
namespace\f64(($l11 + 9464) & 0xFFFFFFFF);
B141:
namespace\f865(($l11 + 9488) & 0xFFFFFFFF);
goto B13;
B93:
$l2 = (F1653::run($l0, $l1, $l5, $l6, $l10));
if (((($l9 & 1) === 0))) { goto B13; }
if (($l2 & 1)) { goto B13; }
$t44 = F1653::run($l0, $l1, $l5, 1235568, $l10);
B13:
$__bloodpdfEngineG0 = ($l11 + 15792) & 0xFFFFFFFF;
}
}
