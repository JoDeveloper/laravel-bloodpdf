<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1092 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
namespace\__fill($__bloodpdfEngineM, ($l2 + 96) & 0xFFFFFFFF, 0, 40);
namespace\__fill($__bloodpdfEngineM, ($l2 + 56) & 0xFFFFFFFF, 0, 40);
namespace\f65(($l2 + 32) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 248, $l4);
$l5 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 240, $l5);
namespace\__storeI64($l2 + 232, (namespace\__loadI64($l2 + 32)));
F887::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 224, $l6);
$l7 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 216, $l7);
namespace\__storeI32($l2 + 212, (namespace\__loadI32($l2 + 12)));
$l1 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 208, $l1);
$l8 = (int)(($l6 < -6917529027641081856));
if ((((($l8) ? (((($l6 >> 56) & 255)) & 31) : $l7) !== 4))) { goto B36; }
$l3 = (int)(((namespace\__loadI32((($l8) ? (($l2 + 208) & 0xFFFFFFFF) : $l1))) === 1869903201));
B36:
if ((($l6 < 1))) { goto B43; }
namespace\f64(($l2 + 208) & 0xFFFFFFFF);
B43:
if (($l3)) { goto B51; }
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0))) { goto B50; }
B51:
if ((($l4 < 1))) { goto B49; }
namespace\f64(($l2 + 232) & 0xFFFFFFFF);
goto B49;
B50:
F1028::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 232) & 0xFFFFFFFF, 47);
if ((($l4 < 1))) { goto B63; }
namespace\f64(($l2 + 232) & 0xFFFFFFFF);
B63:
$l6 = (namespace\__loadI64($l2 + 192));
if ((($l6 !== 0))) { goto B68; }
$t16 = namespace\__loadI32($l2 + 184);
$t17 = namespace\__loadI64($l2 + 200);
namespace\f325($t16, 0, $t17);
goto B49;
B68:
namespace\__storeI64($l2 + 164, 0);
$l3 = 1098060;
namespace\__storeI32($l2 + 160, 1098060);
namespace\__storeI64($l2 + 172, 0);
$l1 = 0;
namespace\__storeI32($l2 + 180, 0);
namespace\__storeI64($l2 + 140, 0);
namespace\__storeI32($l2 + 136, 1098060);
namespace\__storeI64($l2 + 148, 0);
namespace\__storeI32($l2 + 156, 0);
$l9 = (namespace\__loadI32($l2 + 184));
F1115::run(($l2 + 96) & 0xFFFFFFFF, $l9);
$l8 = (namespace\__loadI328U($l2 + 128));
$l10 = ($l8) ? (($l2 + 136) & 0xFFFFFFFF) : (($l2 + 160) & 0xFFFFFFFF);
namespace\__storeI64($l10, (namespace\__loadI64($l2 + 104)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l2 + 120)));
$t23 = namespace\__loadI32($l2 + 96);
$l10 = ($l8) ? 0 : $t23;
$l11 = (namespace\__loadI32($l2 + 132));
$l8 = ($l8) ? ((($l11 > 1)) ? $l11 : 1) : 1;
if ((($l6 === 1))) { goto B107; }
F1115::run(($l2 + 56) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
$t26 = namespace\__loadI64($l2 + 200);
namespace\f325($l9, $l6, $t26);
$l6 = (namespace\__loadI64($l2 + 80));
$l4 = (namespace\__loadI64($l2 + 72));
$l1 = (namespace\__loadI32($l2 + 68));
$l3 = (namespace\__loadI32($l2 + 64));
if (((namespace\__loadI328U($l2 + 88)))) { goto B121; }
$l9 = (namespace\__loadI32($l2 + 56));
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < namespace\__s32(1)))) { goto B105; }
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) <= ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10)))) { goto B105; }
$l7 = (namespace\__loadI64($l2 + 176));
$t37 = namespace\__loadI64($l2 + 168);
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t37) !== 0))) { goto B105; }
$l8 = ((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l4) === 0)) ? (($l9 - $l10) & 0xFFFFFFFF) : $l8;
goto B105;
B121:
$l8 = (namespace\__loadI32($l2 + 92));
$l9 = (int)(($l8 > 1));
if ((((namespace\__loadI64($l2 + 152)) < 1))) { goto B142; }
namespace\f64(($l2 + 136) & 0xFFFFFFFF);
B142:
$l8 = ($l9) ? $l8 : 1;
namespace\__storeI64($l2 + 152, $l6);
namespace\__storeI64($l2 + 144, $l4);
namespace\__storeI32($l2 + 140, $l1);
namespace\__storeI32($l2 + 136, $l3);
$l3 = 1098060;
$l1 = 0;
goto B106;
B107:
$t42 = namespace\__loadI64($l2 + 200);
namespace\f325($l9, 1, $t42);
B106:
$l6 = 0;
$l4 = 0;
$l9 = 0;
B105:
namespace\__storeI32($l0 + 80, $l9);
namespace\__storeI32($l0 + 76, $l8);
namespace\__storeI32($l0 + 72, $l10);
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 160)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 168)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 176)));
namespace\__storeI64($l0 + 40, $l6);
namespace\__storeI64($l0 + 32, $l4);
namespace\__storeI32($l0 + 28, $l1);
namespace\__storeI32($l0 + 24, $l3);
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l0 + 56, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l2 + 152)));
goto B48;
B49:
F2366::run($l0);
B48:
$__bloodpdfEngineG0 = ($l2 + 256) & 0xFFFFFFFF;
}
}
