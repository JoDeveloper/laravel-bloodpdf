<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2396 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 96) & 0xFFFFFFFF, $l0);
$l5 = (namespace\__loadI64($l4 + 112));
namespace\__storeI64($l4 + 216, $l5);
$l6 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 208, $l6);
namespace\__storeI32($l4 + 204, (namespace\__loadI32($l4 + 100)));
$l0 = (namespace\__loadI32($l4 + 96));
namespace\__storeI32($l4 + 200, $l0);
namespace\f65(($l4 + 72) & 0xFFFFFFFF, $l1);
$l7 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 192, $l7);
$l8 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 184, $l8);
namespace\__storeI32($l4 + 180, (namespace\__loadI32($l4 + 76)));
$l9 = (namespace\__loadI32($l4 + 72));
namespace\__storeI32($l4 + 176, $l9);
$l1 = (int)(($l5 < -6917529027641081856));
$l6 = ($l1) ? (((($l5 >> 56) & 255)) & 31) : $l6;
if ((($l6 !== 1))) { goto B35; }
if ((((namespace\__loadI328U((($l1) ? (($l4 + 200) & 0xFFFFFFFF) : $l0))) !== 42))) { goto B35; }
if ((($l7 < 1))) { goto B43; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B43:
$l0 = 1;
if ((($l5 < 1))) { goto B34; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
goto B34;
B35:
$l10 = ((($l7 >> 56) & 255)) & 31;
if (((((($l7 < -6917529027641081856)) ? $l10 : $l8) !== 0))) { goto B54; }
if ((($l7 < 1))) { goto B58; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B58:
$l0 = 0;
if ((($l5 < 1))) { goto B34; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
goto B34;
B54:
$l6 = (\is_int($v64 = $l6 + -7) ? $v64 : namespace\__add64($l6, -7));
if ((((12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B72; }
$l0 = (($l5 < -6917529027641081856)) ? (($l4 + 200) & 0xFFFFFFFF) : $l0;
$t17 = ($l6 & 0xFFFFFFFF);
if ($t17 === 0) { goto B85; } elseif ($t17 === 1) { goto B84; } elseif ($t17 === 2) { goto B80; } elseif ($t17 === 3) { goto B72; } elseif ($t17 === 4) { goto B72; } elseif ($t17 === 5) { goto B83; } elseif ($t17 === 6) { goto B72; } elseif ($t17 === 7) { goto B77; } elseif ($t17 === 8) { goto B72; } elseif ($t17 === 9) { goto B72; } elseif ($t17 === 10) { goto B72; } elseif ($t17 === 11) { goto B72; } elseif ($t17 === 12) { goto B82; } else { goto B85; }
B85:
if (((namespace\f21($l0, 1067883, 7)))) { goto B79; }
if ((($l5 < 1))) { goto B92; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
B92:
$l5 = (F2408::run(($l4 + 176) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B99; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B99:
$l0 = (int)((($l5 & 255) !== 0));
goto B34;
B84:
if ((((namespace\__loadI64($l0)) !== 4496972215512034364))) { goto B81; }
if ((($l5 < 1))) { goto B111; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 192));
$l10 = ((($l7 >> 56) & 255)) & 31;
$l8 = (namespace\__loadI64($l4 + 184));
$l9 = (namespace\__loadI32($l4 + 176));
B111:
$l0 = (int)(($l7 < -6917529027641081856));
$l5 = namespace\__add64((($l0) ? $l10 : $l8), -1);
if ((((2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B123; }
$l0 = ($l0) ? (($l4 + 176) & 0xFFFFFFFF) : $l9;
$t31 = ($l5 & 0xFFFFFFFF);
if ($t31 === 0) { goto B129; } elseif ($t31 === 1) { goto B131; } elseif ($t31 === 2) { goto B130; } else { goto B129; }
B131:
$t32 = namespace\__loadI328U(((((($l7 < -6917529027641081856)) ? (($l4 + 176) & 0xFFFFFFFF) : $l9) + 1) & 0xFFFFFFFF));
$t33 = namespace\__loadI328U($l0);
if ((((((((($t32 << (8 & 31)) & 0xFFFFFFFF) | $t33) + 4294954965) & 0xFFFFFFFF) & 65533) === 0))) { goto B69; }
goto B123;
B130:
$l1 = (($l7 < -6917529027641081856)) ? (($l4 + 176) & 0xFFFFFFFF) : $l9;
$t35 = namespace\__loadI648U((($l1 + 1) & 0xFFFFFFFF));
$t36 = namespace\__loadI648U($l0);
$t37 = namespace\__loadI648U((($l1 + 2) & 0xFFFFFFFF));
if (((((($t35 << (8 & 63)) | $t36) | ($t37 << (16 & 63))) !== 3157552))) { goto B123; }
goto B69;
B129:
if ((((namespace\__loadI328U($l0)) === 48))) { goto B69; }
B123:
F1085::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 12.0, 12.0, $l2, $l3);
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B154; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B154:
if ((((namespace\__loadI328U($l4 + 144)) !== 1))) { goto B160; }
$l0 = (int)(((namespace\__loadI328U($l4 + 168)) === 1));
goto B34;
B160:
$l0 = 0;
goto B34;
B83:
if (((namespace\f21($l0, 1068131, 12)))) { goto B72; }
if ((($l5 < 1))) { goto B174; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
B174:
if (((((namespace\f885(($l4 + 176) & 0xFFFFFFFF, 1246968)) & 1) === 0))) { goto B179; }
$l5 = (namespace\__loadI64($l4 + 192));
$t52 = namespace\__loadI64($l4 + 184);
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t52;
$l7 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if (((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B71; }
namespace\f67(($l4 + 48) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 0, $l7);
$l5 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 136, $l5);
namespace\__storeI64($l4 + 128, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l4 + 48)));
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B198; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B198:
F887::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 32));
if ((($l5 < 1))) { goto B207; }
namespace\f64(($l4 + 120) & 0xFFFFFFFF);
B207:
$l0 = (int)(($l7 !== 0));
goto B34;
B179:
$l0 = 0;
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B34; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
goto B34;
B82:
if (((namespace\f21($l0, 1068144, 19)))) { goto B72; }
if ((($l5 < 1))) { goto B225; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
B225:
F1085::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 12.0, 12.0, $l2, $l3);
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B231; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B231:
$t68 = namespace\__loadI328U($l4 + 144);
$l0 = (namespace\__loadI328U($l4 + 168));
$l0 = (((int)(($t68 === 1))) & ((int)(($l0 < 4)))) & ((int)(($l0 !== 0)));
goto B34;
B81:
if ((((namespace\__loadI64($l0)) !== 4499770451114159676))) { goto B78; }
if ((($l5 < 1))) { goto B246; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
B246:
F887::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 16));
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B254; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B254:
$l0 = (int)(($l5 !== 0));
goto B34;
B80:
if (((namespace\f21($l0, 1067891, 9)))) { goto B72; }
if ((($l5 < 1))) { goto B266; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
B266:
$l5 = (F1029::run(($l4 + 176) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B273; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B273:
$l0 = (int)((($l5 & 255) !== 0));
goto B34;
B79:
if (((namespace\f21($l0, 1068123, 7)))) { goto B282; }
if ((($l5 < 1))) { goto B286; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
B286:
F883::run($l4, ($l4 + 176) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4));
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B294; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B294:
$l0 = (int)(($l5 !== 0));
goto B34;
B282:
if (((namespace\f21($l0, 1067821, 7)))) { goto B72; }
goto B70;
B78:
if ((((namespace\__loadI64($l0)) !== 4496684152123585340))) { goto B72; }
if ((($l5 < 1))) { goto B311; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
B311:
if (((((namespace\f66(($l4 + 176) & 0xFFFFFFFF, 1235592)) & 1) === 0))) { goto B316; }
if (((((namespace\f885(($l4 + 176) & 0xFFFFFFFF, 1235592)) & 1) === 0))) { goto B316; }
$l0 = 1;
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B34; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
goto B34;
B316:
if (((((namespace\f66(($l4 + 176) & 0xFFFFFFFF, 1236024)) & 1) === 0))) { goto B330; }
$l0 = (namespace\f885(($l4 + 176) & 0xFFFFFFFF, 1236024));
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B34; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
goto B34;
B330:
$l0 = 0;
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B34; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
goto B34;
B77:
if ((((namespace\f21($l0, 1067829, 14)) === 0))) { goto B70; }
B72:
if (((namespace\f66(($l4 + 200) & 0xFFFFFFFF, 1247952)) & 1)) { goto B353; }
$l0 = (F300::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B359; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B359:
if ((($l5 < 1))) { goto B34; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
goto B34;
B353:
if ((($l7 < 1))) { goto B370; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B370:
$l0 = 1;
if ((($l5 < 1))) { goto B34; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
goto B34;
B71:
namespace\f45(1443520341, 84);
namespace\__trap();
B70:
if ((($l5 < 1))) { goto B384; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 192));
$l10 = ((($l7 >> 56) & 255)) & 31;
$l8 = (namespace\__loadI64($l4 + 184));
B384:
if (((((($l7 < -6917529027641081856)) ? $l10 : $l8) === 0))) { goto B394; }
$l0 = (namespace\f343(($l4 + 176) & 0xFFFFFFFF, 1244616));
if ((((namespace\__loadI64($l4 + 192)) < 1))) { goto B399; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B399:
$l0 = $l0 ^ 1;
goto B34;
B394:
$l0 = 0;
if ((($l7 < 1))) { goto B34; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
goto B34;
B69:
$l0 = 1;
if ((($l7 < 1))) { goto B34; }
namespace\f64(($l4 + 176) & 0xFFFFFFFF);
B34:
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return $l0;
}
}
