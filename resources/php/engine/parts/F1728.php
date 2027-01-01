<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1728 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = (namespace\__loadI64($l4 + 16));
$t1 = namespace\__loadI64($l4 + 8);
$l9 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1;
if (((((int)(($l9 === 0))) === 0))) { goto B14; }
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
namespace\__storeI328($l0 + 48, 1);
goto B13;
B14:
$l10 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 72, $l10);
namespace\__storeI64($l7 + 64, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 56, (namespace\__loadI64($l4)));
if ((($l10 > 0))) { goto B33; }
if ((($l10 !== -5764607523034234880))) { goto B32; }
B33:
namespace\f73(($l7 + 56) & 0xFFFFFFFF);
B32:
$l10 = (namespace\__loadI64($l3 + 16));
$l11 = (namespace\__loadI64($l3 + 8));
if (($l6 & 1)) { goto B46; }
$l12 = ((($l10 >> 56) & 255)) & 31;
goto B45;
B46:
$l12 = ((($l10 >> 56) & 255)) & 31;
$l6 = (int)(($l10 < -6917529027641081856));
if ((((($l6) ? $l12 : $l11) !== 2))) { goto B45; }
$t12 = namespace\__loadI32($l3);
if ((((namespace\__loadI3216U((($l6) ? $l3 : $t12))) !== 26989))) { goto B45; }
if ((($l9 !== 1))) { goto B45; }
$t16 = namespace\__loadI32($l4);
$l13 = (namespace\__loadI328U(((($l8 < -6917529027641081856)) ? $l4 : $t16)));
if (((((($l13 + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B63; }
$l6 = 8462;
if ((($l13 === 104))) { goto B62; }
if (((((($l13 + 4294967173) & 0xFFFFFFFF) & 255) < 230))) { goto B45; }
$l6 = ($l13 + 119789) & 0xFFFFFFFF;
goto B62;
B63:
$l6 = ($l13 + 119795) & 0xFFFFFFFF;
B62:
if (((((F1297::run($l1, $l2, $l6)) & 1) === 0))) { goto B45; }
namespace\f75(($l7 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, 4239623927);
$l14 = (namespace\__loadI64($l7 + 40));
$l13 = ($l14 & 0xFFFFFFFF);
namespace\__storeI32($l13, $l6);
F1032::run(($l7 + 16) & 0xFFFFFFFF, $l13, 1);
$l15 = (namespace\__loadI64($l7 + 32));
$l16 = (namespace\__loadI64($l7 + 24));
$l6 = (namespace\__loadI32($l7 + 16));
namespace\f85($l14 & 4294967295);
if ((((namespace\__loadI64($l7 + 72)) < 1))) { goto B95; }
namespace\f64(($l7 + 56) & 0xFFFFFFFF);
B95:
namespace\__store24($l7 + 56, $l15, $l16, $l6);
B45:
$l6 = (int)(($l10 < -6917529027641081856));
if ((((($l6) ? $l12 : $l11) !== 2))) { goto B107; }
$t30 = namespace\__loadI32($l3);
$l3 = ($l6) ? $l3 : $t30;
if ((((namespace\__loadI3216U($l3)) !== 28525))) { goto B111; }
if ((($l9 !== 1))) { goto B111; }
$t34 = namespace\__loadI32($l4);
if ((((namespace\__loadI328U(((($l8 < -6917529027641081856)) ? $l4 : $t34))) !== 45))) { goto B111; }
if (((((F1297::run($l1, $l2, 8722)) & 1) === 0))) { goto B111; }
if ((((namespace\__loadI64($l7 + 72)) < 1))) { goto B126; }
namespace\f64(($l7 + 56) & 0xFFFFFFFF);
B126:
namespace\__store24($l7 + 56, 0, 3, 1049177);
B111:
if ((((namespace\__loadI3216U($l3)) !== 28525))) { goto B107; }
$l4 = 0;
$l8 = (namespace\__loadI64($l7 + 72));
$t44 = namespace\__loadI64($l7 + 64);
$l3 = (int)(($l8 < -6917529027641081856));
if ((((($l3) ? (((($l8 >> 56) & 255)) & 31) : $t44) === 3))) { goto B142; }
$l17 = $l5;
goto B141;
B142:
$t46 = namespace\__loadI32($l7 + 56);
$l3 = ($l3) ? (($l7 + 56) & 0xFFFFFFFF) : $t46;
if ((((namespace\f21($l3, 1049181, 3)) === 0))) { goto B152; }
if ((((namespace\f21($l3, 1049193, 3)) === 0))) { goto B152; }
$l17 = $l5;
if (((namespace\f21($l3, 1048890, 3)))) { goto B141; }
B152:
$l17 = $l5 * (1.32);
$l4 = 1;
B141:
$l8 = (namespace\__loadI64($l7 + 72));
$t54 = namespace\__loadI64($l7 + 64);
$l3 = (int)(($l8 < -6917529027641081856));
$l9 = namespace\__add64((($l3) ? (((($l8 >> 56) & 255)) & 31) : $t54), -1);
if ((((2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B170; }
$l6 = (namespace\__loadI32($l7 + 56));
$l3 = ($l3) ? (($l7 + 56) & 0xFFFFFFFF) : $l6;
$t57 = ($l9 & 0xFFFFFFFF);
if ($t57 === 0) { goto B185; } elseif ($t57 === 1) { goto B182; } elseif ($t57 === 2) { goto B184; } else { goto B185; }
B185:
$l3 = (namespace\__loadI328U($l3));
if ((($l3 === 61))) { goto B183; }
if (((((($l3 + 4294967253) & 0xFFFFFFFF) & 253) === 0))) { goto B169; }
goto B170;
B184:
if ((((namespace\f21($l3, 1048959, 3)) === 0))) { goto B183; }
if (((namespace\f21($l3, 1048955, 3)))) { goto B181; }
B183:
$l5 = $l5 * (0.25);
goto B106;
B182:
$t65 = namespace\__loadI328U(((((($l8 < -6917529027641081856)) ? (($l7 + 56) & 0xFFFFFFFF) : $l6) + 1) & 0xFFFFFFFF));
$t66 = namespace\__loadI328U($l3);
$l3 = ((($t65 << (8 & 31)) & 0xFFFFFFFF) | $t66) & 65535;
if ((($l3 === 45506))) { goto B169; }
if ((($l3 !== 38851))) { goto B170; }
goto B169;
B181:
$l6 = (($l8 < -6917529027641081856)) ? (($l7 + 56) & 0xFFFFFFFF) : $l6;
$t69 = namespace\__loadI648U((($l6 + 1) & 0xFFFFFFFF));
$t70 = namespace\__loadI648U($l3);
$t71 = namespace\__loadI648U((($l6 + 2) & 0xFFFFFFFF));
if (((((($t69 << (8 & 63)) | $t70) | ($t71 << (16 & 63))) === 9603298))) { goto B169; }
B170:
$l5 = ($l4) ? ($l5 * (0.1)) : (0.0);
goto B106;
B169:
$l5 = $l5 * (0.19);
goto B106;
B107:
$l17 = $l5;
$l5 = 0.0;
B106:
$l18 = (F1183::run($l1, $l2, ($l7 + 56) & 0xFFFFFFFF, $l17, 0.0, 0, 0));
namespace\f75($l7, 0, 0, 0, 72, 4239623927);
$l8 = (namespace\__loadI64($l7 + 8));
$l4 = (namespace\__loadI32($l7));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 72)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 64)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 56)));
namespace\__storeI64($l4 + 48, 0);
namespace\__storeF64($l4 + 40, $l17);
namespace\__storeF64($l4 + 32, $l17 * (0.258));
namespace\__storeF64($l4 + 24, $l5);
namespace\__storeI64($l4 + 56, 0);
namespace\__storeI328($l4 + 64, 0);
namespace\__storeI328($l0 + 48, 1);
namespace\__storeF64($l0 + 40, $l17 * (0.5));
namespace\__storeF64($l0 + 32, $l17 * (0.52));
namespace\__storeF64($l0 + 24, $l18 + ($l5 + $l5));
namespace\__store24($l0, $l8, 1, $l4);
B13:
$__bloodpdfEngineG0 = ($l7 + 80) & 0xFFFFFFFF;
}
}
