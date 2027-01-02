<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2528 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l11 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadI32(0 + 1299592));
$l13 = (namespace\__loadI64(0 + 1298000));
F57::run(($l11 + 152) & 0xFFFFFFFF, (int)(($l12 === 0)), $l13);
$l14 = (namespace\__loadI64(0 + 1299360));
namespace\__storeI64($l11 + 144, $l14);
if ((($l14 === 0))) { goto B21; }
namespace\__storeI64(0 + 1299360, 0);
B21:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B39; }
$l15 = $l2;
if ((!namespace\__ltu64(((\is_int($v64 = $l1 + $l15) ? $v64 : namespace\__add64($l1, $l15))), 4294967296))) { goto B39; }
if (($l1)) { goto B45; }
if (($l2)) { goto B38; }
B45:
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B37; }
$l16 = $l4;
if ((!namespace\__ltu64(((\is_int($v64 = $l3 + $l16) ? $v64 : namespace\__add64($l3, $l16))), 4294967296))) { goto B37; }
if (($l3)) { goto B56; }
if (($l4)) { goto B36; }
B56:
if (((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) < namespace\__s32(0)))) { goto B35; }
$l14 = $l6;
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + $l14) ? $v64 : namespace\__add64($l5, $l14))), 4294967296))) { goto B35; }
if (($l5)) { goto B67; }
if (($l6)) { goto B34; }
B67:
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < namespace\__s32(0)))) { goto B33; }
$l17 = $l8;
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + $l17) ? $v64 : namespace\__add64($l7, $l17))), 4294967296))) { goto B33; }
if (($l7)) { goto B78; }
if (($l8)) { goto B32; }
B78:
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < namespace\__s32(0)))) { goto B31; }
$l18 = $l10;
if ((!namespace\__ltu64(((\is_int($v64 = $l9 + $l18) ? $v64 : namespace\__add64($l9, $l18))), 4294967296))) { goto B31; }
if (($l9)) { goto B89; }
if (($l10)) { goto B30; }
B89:
F167::run(($l11 + 632) & 0xFFFFFFFF, $l0);
$l2 = 4294967295;
if ((((namespace\__loadI328U($l11 + 632)) === 0))) { goto B26; }
$l8 = ($l11 + 640) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l11 + 296) & 0xFFFFFFFF, $l8, 336);
F706::run(($l11 + 120) & 0xFFFFFFFF, $l5, $l14);
namespace\__storeI64($l11 + 288, (namespace\__loadI64($l11 + 136)));
namespace\__storeI64($l11 + 280, (namespace\__loadI64($l11 + 128)));
namespace\__storeI64($l11 + 272, (namespace\__loadI64($l11 + 120)));
namespace\f65(($l11 + 96) & 0xFFFFFFFF, ($l11 + 272) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l11 + 112));
namespace\__storeI64($l11 + 992, $l19);
namespace\__storeI64($l11 + 984, (namespace\__loadI64($l11 + 104)));
namespace\__storeI64($l11 + 976, (namespace\__loadI64($l11 + 96)));
F284::run(($l11 + 72) & 0xFFFFFFFF, ($l11 + 976) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l11 + 88));
$l20 = (namespace\__loadI64($l11 + 80));
$l4 = (namespace\__loadI32($l11 + 76));
$l5 = (namespace\__loadI32($l11 + 72));
if ((($l19 < 1))) { goto B126; }
namespace\f64(($l11 + 976) & 0xFFFFFFFF);
B126:
namespace\__storeI32($l11 + 1004, $l4);
namespace\__storeI64($l11 + 1016, $l14);
namespace\__storeI64($l11 + 1008, $l20);
namespace\__storeI32($l11 + 1000, $l5);
$l4 = 5;
$l6 = (int)(($l14 < -6917529027641081856));
$l20 = ($l6) ? (((($l14 >> 56) & 255)) & 31) : $l20;
if ((((11 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B136; }
$l6 = ($l6) ? (($l11 + 1000) & 0xFFFFFFFF) : $l5;
$t38 = ($l20 & 0xFFFFFFFF);
if ($t38 === 0) { goto B146; } elseif ($t38 === 1) { goto B136; } elseif ($t38 === 2) { goto B136; } elseif ($t38 === 3) { goto B136; } elseif ($t38 === 4) { goto B145; } elseif ($t38 === 5) { goto B136; } elseif ($t38 === 6) { goto B144; } elseif ($t38 === 7) { goto B136; } elseif ($t38 === 8) { goto B136; } elseif ($t38 === 9) { goto B136; } elseif ($t38 === 10) { goto B143; } elseif ($t38 === 11) { goto B142; } else { goto B146; }
B146:
$l4 = 0;
if ((($l14 >= 1))) { goto B28; }
goto B27;
B145:
if ((((namespace\__loadI32($l6)) !== 1635017060))) { goto B136; }
$l4 = 0;
if ((($l14 >= 1))) { goto B28; }
goto B27;
B144:
$t43 = namespace\__loadI6432U(((((($l14 < -6917529027641081856)) ? (($l11 + 1000) & 0xFFFFFFFF) : $l5) + 2) & 0xFFFFFFFF));
$t44 = namespace\__loadI6432U($l6);
if ((((($t43 << (32 & 63)) | $t44) !== 7305808869282115443))) { goto B136; }
$l4 = 1;
if ((($l14 >= 1))) { goto B28; }
goto B27;
B143:
if (((namespace\f21($l6, 1051283, 10)))) { goto B136; }
$l4 = 3;
if ((($l14 >= 1))) { goto B28; }
goto B27;
B142:
if ((((namespace\f21($l6, 1057815, 11)) === 0))) { goto B29; }
$l4 = ((namespace\f21($l6, 1060324, 11))) ? 5 : 4;
B136:
if ((($l14 < 1))) { goto B27; }
goto B28;
B39:
F51::run(1195136272, 4294967295);
namespace\__trap();
B38:
F51::run(1195136272, 4294967295);
namespace\__trap();
B37:
F51::run(1195136272, 4294967295);
namespace\__trap();
B36:
F51::run(1195136272, 4294967295);
namespace\__trap();
B35:
F51::run(1195136272, 4294967295);
namespace\__trap();
B34:
F51::run(1195136272, 4294967295);
namespace\__trap();
B33:
F51::run(1195136272, 4294967295);
namespace\__trap();
B32:
F51::run(1195136272, 4294967295);
namespace\__trap();
B31:
F51::run(1195136272, 4294967295);
namespace\__trap();
B30:
F51::run(1195136272, 4294967295);
namespace\__trap();
B29:
$l4 = 2;
if ((($l14 < 1))) { goto B27; }
B28:
namespace\f64(($l11 + 1000) & 0xFFFFFFFF);
B27:
if ((((namespace\__loadI64($l11 + 288)) < 1))) { goto B226; }
namespace\f64(($l11 + 272) & 0xFFFFFFFF);
B226:
if ((($l4 === 5))) { goto B232; }
namespace\f93(($l11 + 248) & 0xFFFFFFFF, $l18);
namespace\f205(($l11 + 248) & 0xFFFFFFFF, $l9, $l18);
F706::run(($l11 + 48) & 0xFFFFFFFF, $l1, $l15);
$l14 = (namespace\__loadI64($l11 + 48));
$l20 = (namespace\__loadI64($l11 + 56));
$l18 = (namespace\__loadI64($l11 + 64));
F706::run(($l11 + 24) & 0xFFFFFFFF, $l3, $l16);
$l15 = (namespace\__loadI64($l11 + 24));
$l16 = (namespace\__loadI64($l11 + 32));
$l19 = (namespace\__loadI64($l11 + 40));
F706::run($l11, $l7, $l17);
$l17 = (namespace\__loadI64($l11));
$l21 = (namespace\__loadI64($l11 + 8));
$l22 = (namespace\__loadI64($l11 + 16));
$l5 = (namespace\f69(($l11 + 296) & 0xFFFFFFFF, 104, 2390272545));
namespace\__storeI64($l5 + 64, $l22);
namespace\__storeI64($l5 + 56, $l21);
namespace\__storeI64($l5 + 48, $l17);
namespace\__storeI64($l5 + 40, $l19);
namespace\__storeI64($l5 + 32, $l16);
namespace\__storeI64($l5 + 24, $l15);
namespace\__storeI64($l5 + 16, $l18);
namespace\__storeI64($l5 + 8, $l20);
namespace\__storeI64($l5, $l14);
namespace\__storeI328($l5 + 96, $l4);
namespace\__storeI64($l5 + 72, (namespace\__loadI64($l11 + 248)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l11 + 256)));
namespace\__storeI64($l5 + 88, (namespace\__loadI64($l11 + 264)));
F172::run($l0, ($l11 + 296) & 0xFFFFFFFF);
$l2 = 0;
goto B26;
B232:
F173::run($l8);
B26:
if ((((namespace\__loadI32(0 + 1299592)) === 0))) { goto B282; }
if (((namespace\__loadI32(0 + 1297992)))) { goto B287; }
namespace\__storeI64(0 + 1298000, $l13);
goto B286;
B287:
F55::run($l13);
B286:
if (($l12)) { goto B282; }
F56::run();
B282:
F58::run(($l11 + 152) & 0xFFFFFFFF);
$t76 = namespace\__loadI64(0 + 1299360);
$l14 = (namespace\__loadI64($l11 + 144));
if ((($t76 === $l14))) { goto B301; }
namespace\__storeI64(0 + 1299360, $l14);
B301:
$__bloodpdfEngineG0 = ($l11 + 1024) & 0xFFFFFFFF;
return $l2;
}
}
