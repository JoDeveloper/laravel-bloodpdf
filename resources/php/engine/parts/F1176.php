<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1176 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l6 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI32($l0 + 24);
$l7 = (namespace\__loadI64($l0 + 32));
$l8 = (int)(($l7 !== 0));
$l9 = ($l8) ? $t0 : 1299392;
$t2 = namespace\__loadI328U($l0 + 104);
$l10 = $l8 & $t2;
$l11 = $l2;
$l0 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B25; }
F1261::run(($l6 + 72) & 0xFFFFFFFF, $l0);
$l12 = (namespace\__loadI64($l6 + 80));
$l13 = (namespace\__loadI64($l6 + 72));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B21; }
$l8 = (F1262::run($l0, $l13, $l12));
$l13 = (F1350::run($l9, $l7, $l0, $l13, $l12, 0, $l3, $l4, 0, $l5));
$l12 = $l13 & 255;
$l8 = $l8 & 255;
if ((($l8 === 0))) { goto B40; }
if ((($l12 !== 1))) { goto B44; }
$l0 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B18;
B44:
$l12 = (F1350::run($l9, $l7, 1245680, 0, 0, $l8, $l3, $l4, 0, $l5));
if (((($l12 & 255) !== 1))) { goto B50; }
$l0 = (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B18;
B50:
if ((($l8 !== 2))) { goto B58; }
$l12 = (F1350::run($l9, $l7, 1245680, 0, 0, 3, $l3, $l4, 0, $l5));
if (((($l12 & 255) !== 1))) { goto B58; }
$l0 = (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B18;
B58:
if (($l10)) { goto B21; }
F267::run(($l6 + 48) & 0xFFFFFFFF, $l0);
namespace\__storeI32($l6 + 92, 0);
$l11 = (namespace\__loadI64($l6 + 64));
namespace\__storeI64($l6 + 104, $l11);
namespace\__storeI64($l6 + 96, (namespace\__loadI64($l6 + 56)));
namespace\__storeI32($l6 + 88, (namespace\__loadI32($l6 + 48)));
$l0 = (F1351::run(($l6 + 88) & 0xFFFFFFFF, $l3, $l4));
if ((($l11 < 1))) { goto B18; }
namespace\f64(($l6 + 88) & 0xFFFFFFFF);
goto B18;
B40:
if ((($l12 !== 1))) { goto B86; }
$l0 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B18;
B86:
F267::run(($l6 + 24) & 0xFFFFFFFF, $l0);
namespace\__storeI32($l6 + 140, 0);
$l12 = (namespace\__loadI64($l6 + 40));
namespace\__storeI64($l6 + 152, $l12);
$l13 = (namespace\__loadI64($l6 + 32));
namespace\__storeI64($l6 + 144, $l13);
$l8 = (namespace\__loadI32($l6 + 24));
namespace\__storeI32($l6 + 136, $l8);
$l14 = (int)(($l12 < -6917529027641081856));
$l15 = ($l14) ? (((($l12 >> 56) & 255)) & 31) : $l13;
$l13 = (\is_int($v64 = $l15 + -5) ? $v64 : namespace\__add64($l15, -5));
if ((((10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B23; }
$l8 = ($l14) ? (($l6 + 136) & 0xFFFFFFFF) : $l8;
$t27 = ($l13 & 0xFFFFFFFF);
if ($t27 === 0) { goto B116; } elseif ($t27 === 1) { goto B112; } elseif ($t27 === 2) { goto B113; } elseif ($t27 === 3) { goto B23; } elseif ($t27 === 4) { goto B110; } elseif ($t27 === 5) { goto B23; } elseif ($t27 === 6) { goto B115; } elseif ($t27 === 7) { goto B111; } elseif ($t27 === 8) { goto B23; } elseif ($t27 === 9) { goto B23; } elseif ($t27 === 10) { goto B114; } else { goto B116; }
B116:
$t28 = namespace\__loadI6432U((($l8 + 1) & 0xFFFFFFFF));
$t29 = namespace\__loadI6432U($l8);
if ((((($t28 << (32 & 63)) | $t29) !== 8315172586450151796))) { goto B23; }
goto B109;
B115:
$l14 = (namespace\__loadI328U($l8));
if ((($l14 === 99))) { goto B126; }
if ((($l14 !== 116))) { goto B23; }
if (((namespace\f21($l8, 1055186, 11)))) { goto B23; }
goto B109;
B126:
if (((namespace\f21($l8, 1050413, 11)))) { goto B23; }
goto B109;
B114:
if (((namespace\f21($l8, 1055222, 15)))) { goto B23; }
goto B109;
B113:
$t40 = namespace\__loadI6432U((($l8 + 3) & 0xFFFFFFFF));
$t41 = namespace\__loadI6432U($l8);
if ((((($t40 << (32 & 63)) | $t41) !== 8243110633239048035))) { goto B23; }
goto B109;
B112:
$t43 = namespace\__loadI6432U((($l8 + 2) & 0xFFFFFFFF));
$t44 = namespace\__loadI6432U($l8);
if ((((($t43 << (32 & 63)) | $t44) !== 7813572100453398899))) { goto B23; }
goto B109;
B111:
if ((((namespace\f21($l8, 1052725, 12)) === 0))) { goto B109; }
goto B23;
B110:
if (((namespace\f21($l8, 1060790, 9)))) { goto B23; }
B109:
$l14 = 1;
if (((F268::run(($l6 + 136) & 0xFFFFFFFF)) & 1)) { goto B170; }
if (((F269::run(($l6 + 136) & 0xFFFFFFFF)) & 1)) { goto B24; }
$l14 = 3;
if ((($l15 === 12))) { goto B178; }
if ((($l15 !== 6))) { goto B170; }
if (((namespace\f21($l8, 1055805, 6)))) { goto B170; }
goto B24;
B178:
if ((((namespace\f21($l8, 1052725, 12)) === 0))) { goto B24; }
B170:
$l13 = (F1350::run($l9, $l7, 1245680, 0, 0, $l14, $l3, $l4, 0, $l5));
if (((($l13 & 255) !== 1))) { goto B24; }
$l0 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
if ((($l12 < 1))) { goto B18; }
namespace\f64(($l6 + 136) & 0xFFFFFFFF);
goto B18;
B25:
$l11 = (F1350::run($l9, $l7, 1245680, 0, 0, 3, $l3, $l4, 0, $l5));
if (((($l11 & 255) !== 1))) { goto B202; }
$l0 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B18;
B202:
$l11 = (F1350::run($l9, $l7, 1245680, 0, 0, 0, $l3, $l4, 0, $l5));
if (((($l11 & 255) !== 1))) { goto B210; }
$l0 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B18;
B210:
if (((((int)(($l2 === 0))) === 0))) { goto B219; }
$l11 = 0;
$l12 = 10;
$l0 = 1057289;
goto B218;
B219:
F267::run($l6, $l1);
$l11 = (namespace\__loadI64($l6 + 16));
$l12 = (namespace\__loadI64($l6 + 8));
$l0 = (namespace\__loadI32($l6));
B218:
namespace\__storeI64($l6 + 120, $l12);
namespace\__storeI32($l6 + 116, 0);
namespace\__storeI32($l6 + 112, $l0);
namespace\__storeI64($l6 + 128, $l11);
$l0 = (F1351::run(($l6 + 112) & 0xFFFFFFFF, $l3, $l4));
if ((($l11 < 1))) { goto B18; }
namespace\f64(($l6 + 112) & 0xFFFFFFFF);
goto B18;
B24:
if (($l10)) { goto B246; }
$l0 = (F1351::run(($l6 + 136) & 0xFFFFFFFF, $l3, $l4));
if ((($l12 < 1))) { goto B18; }
namespace\f64(($l6 + 136) & 0xFFFFFFFF);
goto B18;
B246:
if ((($l12 > 0))) { goto B22; }
goto B21;
B23:
if ((($l12 < 1))) { goto B21; }
B22:
namespace\f64(($l6 + 136) & 0xFFFFFFFF);
B21:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
B18:
$__bloodpdfEngineG0 = ($l6 + 160) & 0xFFFFFFFF;
return $l0;
}
}
