<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1095 {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F284::run(($l3 + 120) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l3 + 292, 0);
namespace\__storeI32($l3 + 288, 1098293);
namespace\__storeI64($l3 + 300, 0);
namespace\__storeI32($l3 + 308, 0);
$l4 = (namespace\__loadI64($l3 + 136));
namespace\__storeI64($l3 + 328, $l4);
$l5 = (namespace\__loadI64($l3 + 128));
namespace\__storeI64($l3 + 320, $l5);
namespace\__storeI64($l3 + 312, (namespace\__loadI64($l3 + 120)));
$l6 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
$l5 = (namespace\__loadI64($l1 + 16));
$t4 = namespace\__loadI64($l1 + 8);
$l7 = (int)(($l5 < -6917529027641081856));
$l8 = ($l7) ? (((($l5 >> 56) & 255)) & 31) : $t4;
$t5 = namespace\__loadI32($l1);
$l9 = ($l7) ? $l1 : $t5;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B48; }
F1958::run(($l3 + 104) & 0xFFFFFFFF, ($l3 + 312) & 0xFFFFFFFF, 1240776, $l5);
if (((((int)(((namespace\__loadI64($l3 + 104)) === 0))) === 0))) { goto B47; }
$l5 = (namespace\__loadI64($l3 + 112));
$l10 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
if (((($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B46; }
$l11 = 0;
$l12 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = ($l9 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = $l11 & 255;
$l5 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B70; }
$l12 = $l5;
goto B43;
B70:
$l14 = (namespace\__loadI328U($l7));
if ((($l13 === 0))) { goto B67; }
$l15 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((($l14 !== 92))) { goto B81; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B81; }
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
continue 1;
B81:
break;
}
$l11 = (($l14 === $l13)) ? 0 : $l11;
$l12 = $l15;
continue 1;
B67:
$t16 = ($l14 + 4294967257) & 0xFFFFFFFF;
if ($t16 === 0) { goto B96; } elseif ($t16 === 1) { goto B97; } elseif ($t16 === 2) { goto B43; } else { goto B98; }
B98:
if ((($l14 === 34))) { goto B96; }
B97:
$l14 = 0;
B96:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l11 = $l14;
continue 1;
}
B48:
if ((($l4 < 1))) { goto B44; }
goto B45;
B47:
if ((($l4 >= 1))) { goto B45; }
goto B44;
B46:
namespace\f45(1530372235, 24);
namespace\__trap();
B45:
namespace\f64(($l3 + 312) & 0xFFFFFFFF);
B44:
$l14 = ($l3 + 288) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l3 + 304));
$l15 = (namespace\__loadI64($l3 + 296));
$l7 = (namespace\__loadI32($l3 + 292));
goto B39;
B43:
namespace\f67(($l3 + 80) & 0xFFFFFFFF, $l1, $l10, $l12);
namespace\__storeI64($l3 + 232, (namespace\__loadI64($l3 + 96)));
namespace\__storeI64($l3 + 224, (namespace\__loadI64($l3 + 88)));
namespace\__storeI64($l3 + 216, (namespace\__loadI64($l3 + 80)));
namespace\f65(($l3 + 56) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 72));
$l15 = (namespace\__loadI64($l3 + 64));
$l7 = (namespace\__loadI32($l3 + 60));
$l14 = (namespace\__loadI32($l3 + 56));
if ((((namespace\__loadI64($l3 + 232)) < 1))) { goto B150; }
namespace\f64(($l3 + 216) & 0xFFFFFFFF);
B150:
namespace\__storeI64($l3 + 208, $l5);
namespace\__storeI64($l3 + 200, $l15);
namespace\__storeI32($l3 + 196, $l7);
namespace\__storeI32($l3 + 192, $l14);
F1838::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 192) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 48));
$l15 = (namespace\__loadI64($l3 + 40));
$l7 = (namespace\__loadI32($l3 + 36));
$l14 = (namespace\__loadI32($l3 + 32));
if ((((namespace\__loadI64($l3 + 208)) < 1))) { goto B169; }
namespace\f64(($l3 + 192) & 0xFFFFFFFF);
B169:
namespace\__storeI64($l3 + 280, $l5);
namespace\__storeI64($l3 + 272, $l15);
namespace\__storeI32($l3 + 268, $l7);
namespace\__storeI32($l3 + 264, $l14);
F284::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 264) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 256, $l10);
namespace\__storeI64($l3 + 248, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l3 + 240, (namespace\__loadI64($l3 + 8)));
if (((((namespace\f66(($l3 + 240) & 0xFFFFFFFF, 1223584)) & 1) === 0))) { goto B197; }
if (((($l2 & 1) === 0))) { goto B196; }
if (((((namespace\f66(($l3 + 240) & 0xFFFFFFFF, 1223632)) & 1) === 0))) { goto B195; }
if ((($l10 >= 1))) { goto B194; }
goto B192;
B197:
if ((($l10 < 1))) { goto B210; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
B210:
if (($l2 & 1)) { goto B189; }
$l15 = (namespace\__loadI64($l3 + 304));
$t50 = namespace\__loadI64($l3 + 296);
if (((((int)((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t50) === 0))) === 0))) { goto B188; }
$l10 = (namespace\__loadI64($l3 + 280));
namespace\__storeI64($l3 + 160, $l10);
namespace\__storeI64($l3 + 152, (namespace\__loadI64($l3 + 272)));
namespace\__storeI64($l3 + 144, (namespace\__loadI64($l3 + 264)));
if ((($l10 > 0))) { goto B230; }
if ((($l10 !== -5764607523034234880))) { goto B229; }
B230:
namespace\f115(($l3 + 144) & 0xFFFFFFFF);
B229:
if ((($l5 < 1))) { goto B238; }
namespace\f64(($l3 + 264) & 0xFFFFFFFF);
B238:
if ((($l15 < 1))) { goto B243; }
namespace\f64(($l3 + 288) & 0xFFFFFFFF);
B243:
namespace\__storeI64($l3 + 304, (namespace\__loadI64($l3 + 160)));
namespace\__storeI64($l3 + 296, (namespace\__loadI64($l3 + 152)));
namespace\__storeI64($l3 + 288, (namespace\__loadI64($l3 + 144)));
goto B187;
B196:
if ((($l10 < 1))) { goto B256; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
B256:
if ((((namespace\__loadI64($l3 + 304)) < 1))) { goto B261; }
namespace\f64(($l3 + 288) & 0xFFFFFFFF);
B261:
if ((($l4 >= 1))) { goto B40; }
$l14 = ($l3 + 264) & 0xFFFFFFFF;
goto B39;
B195:
if (((((namespace\f66(($l3 + 240) & 0xFFFFFFFF, 1223608)) & 1) === 0))) { goto B193; }
if ((($l10 < 1))) { goto B192; }
B194:
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
goto B192;
B193:
$l14 = (namespace\f66(($l3 + 240) & 0xFFFFFFFF, 1223656));
if ((($l10 < 1))) { goto B283; }
namespace\f64(($l3 + 240) & 0xFFFFFFFF);
B283:
if (((($l14 & 1) === 0))) { goto B191; }
B192:
$l15 = (namespace\__loadI64($l3 + 304));
$t73 = namespace\__loadI64($l3 + 296);
if (((((int)((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t73) === 0))) === 0))) { goto B190; }
$l10 = (namespace\__loadI64($l3 + 280));
namespace\__storeI64($l3 + 184, $l10);
namespace\__storeI64($l3 + 176, (namespace\__loadI64($l3 + 272)));
namespace\__storeI64($l3 + 168, (namespace\__loadI64($l3 + 264)));
if ((($l10 > 0))) { goto B304; }
if ((($l10 !== -5764607523034234880))) { goto B303; }
B304:
namespace\f115(($l3 + 168) & 0xFFFFFFFF);
B303:
if ((($l5 < 1))) { goto B312; }
namespace\f64(($l3 + 264) & 0xFFFFFFFF);
B312:
if ((($l15 < 1))) { goto B317; }
namespace\f64(($l3 + 288) & 0xFFFFFFFF);
B317:
namespace\__storeI64($l3 + 304, (namespace\__loadI64($l3 + 184)));
namespace\__storeI64($l3 + 296, (namespace\__loadI64($l3 + 176)));
namespace\__storeI64($l3 + 288, (namespace\__loadI64($l3 + 168)));
goto B187;
B191:
if ((((namespace\__loadI64($l3 + 304)) < 1))) { goto B330; }
namespace\f64(($l3 + 288) & 0xFFFFFFFF);
B330:
if ((($l4 >= 1))) { goto B40; }
$l14 = ($l3 + 264) & 0xFFFFFFFF;
goto B39;
B190:
if ((($l5 < 1))) { goto B187; }
namespace\f64(($l3 + 264) & 0xFFFFFFFF);
goto B187;
B189:
if ((($l5 < 1))) { goto B187; }
namespace\f64(($l3 + 264) & 0xFFFFFFFF);
goto B187;
B188:
if ((($l5 < 1))) { goto B187; }
namespace\f64(($l3 + 264) & 0xFFFFFFFF);
B187:
$l5 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
if ((($l5 !== 0))) { continue 1; }
break;
}
namespace\f45(1530372235, 160);
namespace\__trap();
B40:
namespace\f64(($l3 + 312) & 0xFFFFFFFF);
$l14 = ($l3 + 264) & 0xFFFFFFFF;
B39:
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeI64($l0 + 8, $l15);
namespace\__storeI32($l0 + 4, $l7);
namespace\__storeI32($l0, (namespace\__loadI32($l14)));
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
}
}
