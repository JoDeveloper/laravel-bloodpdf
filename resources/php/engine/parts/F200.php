<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F200 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l4 = ($__bloodpdfEngineG0 - 720) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f183(($l4 + 664) & 0xFFFFFFFF, $l1, 1245528);
namespace\f183(($l4 + 552) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, 1245672);
$l5 = (namespace\f196(($l4 + 552) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 552)) < 2))) { goto B18; }
namespace\f179(($l4 + 552) & 0xFFFFFFFF);
B18:
namespace\f183(($l4 + 496) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, 1246560);
$l6 = (namespace\f196(($l4 + 496) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 496)) < 2))) { goto B27; }
namespace\f179(($l4 + 496) & 0xFFFFFFFF);
B27:
$l7 = (F230::run($l1));
namespace\f183(($l4 + 440) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, 1246944);
$l8 = (namespace\f196(($l4 + 440) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 440)) < 2))) { goto B38; }
namespace\f179(($l4 + 440) & 0xFFFFFFFF);
B38:
namespace\f183(($l4 + 384) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, 1245408);
if ((((namespace\__loadI328U($l4 + 664)) < 2))) { goto B45; }
namespace\f179(($l4 + 664) & 0xFFFFFFFF);
B45:
$l9 = (namespace\f196(($l4 + 384) & 0xFFFFFFFF, 0.0));
if ((((namespace\__loadI328U($l4 + 384)) < 2))) { goto B53; }
namespace\f179(($l4 + 384) & 0xFFFFFFFF);
B53:
$l7 = $l7 + $l8;
namespace\f183(($l4 + 608) & 0xFFFFFFFF, $l1, 1246008);
$l1 = (namespace\__loadI328U($l4 + 608));
if ((($l1 !== 5))) { goto B68; }
namespace\f183(($l4 + 328) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1246632);
$t17 = namespace\__loadI328U($l4 + 336);
$l1 = (namespace\__loadI328U($l4 + 328));
$l10 = (($l1 === 1)) ? $t17 : 2;
$l10 = ((int)((($l10 & 255) === 2))) | $l10;
if ((($l1 < 2))) { goto B79; }
namespace\f179(($l4 + 328) & 0xFFFFFFFF);
B79:
if (((($l10 & 1) === 0))) { goto B67; }
namespace\f183(($l4 + 272) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1245864);
namespace\f183(($l4 + 216) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, 1246224);
if ((((namespace\__loadI328U($l4 + 272)) < 2))) { goto B88; }
namespace\f179(($l4 + 272) & 0xFFFFFFFF);
B88:
$l8 = (namespace\f196(($l4 + 216) & 0xFFFFFFFF, 12.0));
if ((((namespace\__loadI328U($l4 + 216)) < 2))) { goto B96; }
namespace\f179(($l4 + 216) & 0xFFFFFFFF);
B96:
namespace\f183(($l4 + 160) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1247064);
$l11 = (namespace\f196(($l4 + 160) & 0xFFFFFFFF, 10.0));
if ((((namespace\__loadI328U($l4 + 160)) < 2))) { goto B105; }
namespace\f179(($l4 + 160) & 0xFFFFFFFF);
B105:
$l8 = (F197::run($l8, $l11));
namespace\f183(($l4 + 104) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1245408);
$l8 = $l8 + (12.0);
$l1 = (namespace\__loadI328U($l4 + 104));
if ((($l1 < 2))) { goto B66; }
namespace\f179(($l4 + 104) & 0xFFFFFFFF);
goto B65;
B68:
if ((($l1 < 2))) { goto B61; }
namespace\f179(($l4 + 608) & 0xFFFFFFFF);
goto B61;
B67:
namespace\f179(($l4 + 608) & 0xFFFFFFFF);
goto B61;
B66:
if ((($l1 === 0))) { goto B64; }
B65:
namespace\f179(($l4 + 608) & 0xFFFFFFFF);
goto B63;
B64:
namespace\f183(($l4 + 48) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1246944);
namespace\f179(($l4 + 608) & 0xFFFFFFFF);
$l1 = 0;
namespace\f190($l4, ($l4 + 48) & 0xFFFFFFFF, 1097744, 0, 0, 0);
$l12 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 40, $l12);
$l13 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 32, $l13);
namespace\__storeI32($l4 + 28, (namespace\__loadI32($l4 + 4)));
$l10 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 24, $l10);
if ((((namespace\__loadI328U($l4 + 48)) < 2))) { goto B151; }
namespace\f179(($l4 + 48) & 0xFFFFFFFF);
B151:
$l14 = (int)(($l12 < -6917529027641081856));
if ((((($l14) ? (((($l12 >> 56) & 255)) & 31) : $l13) !== 6))) { goto B157; }
$l1 = (int)(((namespace\f21(($l14) ? (($l4 + 24) & 0xFFFFFFFF) : $l10, 1055336, 6)) === 0));
B157:
if ((($l12 < 1))) { goto B164; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B164:
if ((($l1 === 0))) { goto B62; }
B63:
$l9 = $l9 + $l8;
goto B61;
B62:
$l7 = $l7 + $l8;
B61:
$l2 = (F197::run(1.0, ($l2 - $l5) - $l6));
namespace\__storeF64($l0 + 24, (F197::run(1.0, ($l3 - $l7) - $l9)));
namespace\__storeF64($l0 + 16, $l2);
namespace\__storeF64($l0 + 8, $l7);
namespace\__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 720) & 0xFFFFFFFF;
}
}
