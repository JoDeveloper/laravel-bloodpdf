<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1647 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
F2088::run(($l11 + 224) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1226504, $l10);
if (((namespace\__loadI328U($l11 + 224)))) { goto B20; }
$l1 = 0;
goto B19;
B20:
$l3 = (namespace\__loadI328U($l11 + 330));
$l12 = (namespace\__loadF64($l11 + 272));
$l13 = (namespace\__loadF64($l11 + 264));
$l14 = (namespace\__loadF64($l11 + 256));
$l15 = (namespace\__loadF64($l11 + 248));
$l16 = (namespace\__loadF64($l11 + 240));
$l17 = (namespace\__loadF64($l11 + 232));
$l18 = (namespace\__loadI64($l11 + 320));
$l19 = (F945::run($l8, $l9));
$l20 = (namespace\__loadI32($l11 + 304));
$l21 = (namespace\__loadI64($l11 + 312));
$l4 = (($l21 === 0)) ? 1299584 : $l20;
$l10 = (namespace\__loadI328U($l11 + 328));
$l22 = (namespace\__loadF64($l2 + 352));
$l23 = (F2089::run($l1, $l4, $l21, 1226504, 1226384, $l10, $l8, $l8 * (0.5), 0.5, $l22));
$l24 = (F2089::run($l1, $l4, $l21, 1226504, 1226528, $l10, $l9, $l9 * (0.5), 0.5, $l22));
$l25 = $l19 * (0.7071067811865475);
$l19 = (F2089::run($l1, $l4, $l21, 1226504, 1234008, $l10, $l25, $l25 * (0.5), 0.5, $l22));
$l8 = (F2089::run($l1, $l4, $l21, 1226504, 1226456, $l10, $l8, $l23, $l23, $l22));
$l9 = (F2089::run($l1, $l4, $l21, 1226504, 1226600, $l10, $l9, $l24, $l24, $l22));
$l22 = (F2089::run($l1, $l4, $l21, 1226504, 1228760, $l10, $l25, 0.0, 0.0, $l22));
if ((($l18 === 0))) { goto B67; }
namespace\f80($l20);
B67:
$l4 = 1;
if (((((int)(((\abs((namespace\__loadF64($l7 + 8)))) < (1.0E-6)))) === 0))) { goto B73; }
$l4 = 1;
if (((((int)(((\abs((namespace\__loadF64($l7 + 16)))) < (1.0E-6)))) === 0))) { goto B73; }
$l4 = 0;
B73:
$l20 = ($l0 + 16) & 0xFFFFFFFF;
$l2 = $l3 & 1;
$l1 = ($l11 + 280) & 0xFFFFFFFF;
$l3 = ($l11 + 232) & 0xFFFFFFFF;
if (($l10 & 1)) { goto B89; }
if ((((((int)(((\abs($l16)) < (1.0E-6)))) ^ 1) | (((int)(((\abs($l15)) < (1.0E-6)))) ^ 1)) | $l4)) { goto B88; }
if (((((namespace\__loadI328U($l6)) & 255) === 0))) { goto B88; }
namespace\__storeI32($l0 + 144, 16843009);
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0 + 148, 1);
namespace\__storeI3216($l0 + 149, 1024);
$l25 = \abs($l17);
namespace\__storeF64($l0 + 136, $l22 * $l25);
namespace\__storeF64($l0 + 128, ($l9 * $l14) + $l12);
namespace\__storeF64($l0 + 120, ($l8 * $l17) + $l13);
namespace\__storeF64($l0 + 112, $l19 * (\abs($l14)));
namespace\__storeF64($l0 + 104, $l19 * $l25);
namespace\__storeF64($l0 + 96, ($l24 * $l14) + $l12);
namespace\__storeF64($l0 + 88, ($l23 * $l17) + $l13);
goto B87;
B89:
F1504::run(($l11 + 80) & 0xFFFFFFFF, $l7, $l3);
if ((((namespace\__loadI328U($l6)) === 0))) { goto B112; }
if (((((int)(((\abs((namespace\__loadF64($l11 + 88)))) < (1.0E-6)))) === 0))) { goto B112; }
if (((((int)(((\abs((namespace\__loadF64($l11 + 96)))) < (1.0E-6)))) === 0))) { goto B112; }
$l25 = (namespace\__loadF64($l6 + 16));
$l14 = (namespace\__loadF64($l6 + 8));
F946::run(($l11 + 16) & 0xFFFFFFFF, ($l11 + 80) & 0xFFFFFFFF, $l23, $l24);
$l23 = (namespace\__loadF64($l11 + 16));
$l24 = (namespace\__loadF64($l11 + 24));
F946::run($l11, ($l11 + 80) & 0xFFFFFFFF, $l8, $l9);
$l9 = (namespace\__loadF64($l11));
$l8 = (namespace\__loadF64($l11 + 8));
namespace\__storeI32($l0 + 144, 0);
namespace\__storeF64($l0 + 96, $l24 - $l25);
namespace\__storeF64($l0 + 88, $l23 - $l14);
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI3216($l0 + 148, 0);
namespace\__storeI328($l0 + 150, 4);
namespace\__storeF64($l0 + 128, $l8 - $l25);
namespace\__storeF64($l0 + 120, $l9 - $l14);
$l9 = \abs((namespace\__loadF64($l11 + 80)));
namespace\__storeF64($l0 + 136, $l22 * $l9);
$t43 = namespace\__loadF64($l11 + 104);
namespace\__storeF64($l0 + 112, $l19 * (\abs($t43)));
namespace\__storeF64($l0 + 104, $l19 * $l9);
goto B87;
B112:
namespace\__copy($__bloodpdfEngineM, $l20, ($l11 + 80) & 0xFFFFFFFF, 48);
namespace\__storeI3216($l0 + 149, 1024);
namespace\__storeI32($l0 + 145, 16843009);
namespace\__storeI328($l0 + 144, 0);
namespace\__storeF64($l0 + 136, $l22);
namespace\__storeF64($l0 + 128, $l9);
namespace\__storeF64($l0 + 120, $l8);
namespace\__storeF64($l0 + 112, $l19);
namespace\__storeF64($l0 + 104, $l19);
namespace\__storeF64($l0 + 96, $l24);
namespace\__storeF64($l0 + 88, $l23);
namespace\__storeI328($l0 + 8, 1);
goto B87;
B88:
namespace\__storeI64($l11 + 184, 0);
namespace\__storeI64($l11 + 192, 0);
namespace\__storeF64($l11 + 176, (namespace\__loadF64($l5 + 16)));
namespace\__storeF64($l11 + 216, (namespace\__loadF64($l5 + 8)));
namespace\__storeF64($l11 + 208, (namespace\__loadF64($l5)));
namespace\__storeF64($l11 + 200, (namespace\__loadF64($l5 + 24)));
F1504::run(($l11 + 32) & 0xFFFFFFFF, $l7, ($l11 + 176) & 0xFFFFFFFF);
F1504::run(($l11 + 128) & 0xFFFFFFFF, ($l11 + 32) & 0xFFFFFFFF, $l3);
namespace\__storeI328($l0 + 8, 1);
namespace\__copy($__bloodpdfEngineM, $l20, ($l11 + 128) & 0xFFFFFFFF, 48);
namespace\__storeI3216($l0 + 149, 1024);
namespace\__storeI32($l0 + 145, 16843009);
namespace\__storeI328($l0 + 144, 0);
namespace\__storeF64($l0 + 136, $l22);
namespace\__storeF64($l0 + 128, $l9);
namespace\__storeF64($l0 + 120, $l8);
namespace\__storeF64($l0 + 112, $l19);
namespace\__storeF64($l0 + 104, $l19);
namespace\__storeF64($l0 + 96, $l24);
namespace\__storeF64($l0 + 88, $l23);
B87:
namespace\__storeI328($l0 + 152, 0);
namespace\__storeI328($l0 + 151, $l2);
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l1)));
namespace\__storeI64($l0 + 72, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l1 + 16)));
$l1 = 1;
B19:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l11 + 336) & 0xFFFFFFFF;
}
}
