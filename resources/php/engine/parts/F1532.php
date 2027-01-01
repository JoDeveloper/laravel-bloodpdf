<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1532 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 3536) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
namespace\__zero24($l13 + 200);
namespace\__storeI64($l13 + 192, 0);
$t0 = namespace\__loadI64($l1 + 264);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B22; }
$l14 = ((namespace\__loadI32($l1 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l13 + 408) & 0xFFFFFFFF, $l14, 3128);
F135::run(($l13 + 408) & 0xFFFFFFFF);
F142::run(($l13 + 376) & 0xFFFFFFFF, ($l13 + 408) & 0xFFFFFFFF, $l6);
F143::run(($l13 + 344) & 0xFFFFFFFF, ($l13 + 408) & 0xFFFFFFFF);
F507::run(($l13 + 312) & 0xFFFFFFFF, ($l13 + 408) & 0xFFFFFFFF, $l6);
$l15 = (namespace\__loadF64($l13 + 392));
$l16 = (namespace\__loadF64($l13 + 376));
$l17 = (namespace\__loadF64($l13 + 344));
$l18 = (namespace\__loadF64($l13 + 360));
$l19 = (namespace\__loadF64($l13 + 400));
$l20 = (namespace\__loadF64($l13 + 384));
$l21 = (namespace\__loadF64($l13 + 368));
$l22 = (namespace\__loadF64($l13 + 352));
$l23 = (($l19 + $l20) + $l21) + $l22;
if (((($l9 & 255) === 0))) { goto B50; }
$l6 = 0.0;
$l10 = $l10 - $l23;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B20; }
$l6 = $l10;
if ((($l10 != (0.0)))) { goto B20; }
goto B21;
B50:
namespace\f508(($l13 + 24) & 0xFFFFFFFF, ($l13 + 1856) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l13 + 24)) !== 1))) { goto B63; }
$t16 = namespace\__loadI328U($l13 + 3445);
$t17 = namespace\__loadI64($l13 + 32);
$t18 = F509::run($t16, \unpack('e', \pack('q', $t17))[1], $l20, $l19, $l22, $l21);
$l6 = (F510::run(($l13 + 408) & 0xFFFFFFFF, $t18, $l6, $l20, $l19, $l22, $l21));
goto B20;
B63:
$l24 = (namespace\__loadI64($l5 + 16));
$t21 = namespace\__loadI64($l5 + 8);
if (((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $t21) === 0))) { goto B21; }
F1541::run(($l13 + 272) & 0xFFFFFFFF, $l2, $l5, ($l13 + 408) & 0xFFFFFFFF);
$l10 = 0.0;
$l25 = $l6 - $l23;
if (((((int)(($l25 >= (0.0)))) === 0))) { goto B81; }
$l10 = $l25;
if ((($l25 != (0.0)))) { goto B81; }
$l10 = 0.0;
B81:
$l25 = (namespace\__loadF64($l13 + 280));
if ((($l10 < $l25))) { goto B90; }
if ((($l25 != $l25))) { goto B90; }
if ((($l10 == $l25))) { goto B97; }
$l10 = $l25;
goto B90;
B97:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
B90:
$l6 = (F510::run(($l13 + 408) & 0xFFFFFFFF, $l10, $l6, $l20, $l19, $l22, $l21));
goto B20;
B22:
namespace\f48(1354896484, 1);
namespace\__trap();
B21:
$l6 = 0.0;
B20:
namespace\__zero24($l13 + 248);
$l24 = (namespace\__loadI64($l5 + 16));
$t31 = namespace\__loadI64($l5 + 8);
if (((((int)((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $t31) === 0))) === 0))) { goto B119; }
$l21 = 0.0;
goto B118;
B119:
namespace\__zero24($l13 + 224);
$t33 = namespace\__loadI64($l1 + 1624);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN)))) { goto B117; }
$t36 = namespace\__loadI32((((((namespace\__loadI32($l1 + 1616)) + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1212::run(($l13 + 224) & 0xFFFFFFFF, $l2, $l5, $l14, $l3, $t36, $l8);
namespace\__storeI64($l13 + 56, (namespace\__loadI64($l13 + 240)));
namespace\__storeI64($l13 + 48, (namespace\__loadI64($l13 + 232)));
namespace\__storeI64($l13 + 40, (namespace\__loadI64($l13 + 224)));
$l10 = $l17 + $l16;
$l21 = $l21 + $l19;
$l19 = 1.0;
if ((($l6 < (1.0)))) { goto B146; }
if ((($l6 != $l6))) { goto B146; }
$l19 = $l6;
if ((($l6 != (1.0)))) { goto B146; }
$l19 = 1.0;
B146:
F1187::run(($l13 + 192) & 0xFFFFFFFF, $l1, $l2, ($l13 + 40) & 0xFFFFFFFF, $l21, $l10, $l19, $l3);
namespace\__storeI64($l13 + 264, (namespace\__loadI64($l13 + 208)));
namespace\__storeI64($l13 + 256, (namespace\__loadI64($l13 + 200)));
namespace\__storeI64($l13 + 248, (namespace\__loadI64($l13 + 192)));
$l21 = (namespace\__loadF64($l13 + 216));
namespace\f153(0, 0, 0);
B118:
$l19 = (($l16 + $l15) + $l17) + $l18;
if (((($l11 & 255) === 0))) { goto B169; }
$l16 = 0.0;
namespace\f865(($l13 + 408) & 0xFFFFFFFF);
$l17 = $l12 - $l19;
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B168; }
$l16 = $l17;
if ((($l17 != (0.0)))) { goto B168; }
$l16 = 0.0;
goto B168;
B169:
namespace\f508(($l13 + 8) & 0xFFFFFFFF, ($l13 + 1880) & 0xFFFFFFFF, $l7);
if ((((namespace\__loadI64($l13 + 8)) !== 1))) { goto B184; }
$t52 = namespace\__loadI328U($l13 + 3445);
$t53 = namespace\__loadI64($l13 + 16);
$t54 = F1188::run($t52, \unpack('e', \pack('q', $t53))[1], $l16, $l15, $l17, $l18);
$l16 = (F1113::run(($l13 + 408) & 0xFFFFFFFF, $t54, $l7, $l16, $l15, $l17, $l18));
namespace\f865(($l13 + 408) & 0xFFFFFFFF);
goto B168;
B184:
if (((((int)(($l6 > (0.0)))) === 0))) { goto B197; }
if ((((namespace\__loadF64($l13 + 3336)) > (0.001)))) { goto B196; }
B197:
$l16 = (F1113::run(($l13 + 408) & 0xFFFFFFFF, $l21, $l7, $l16, $l15, $l17, $l18));
namespace\f865(($l13 + 408) & 0xFFFFFFFF);
goto B168;
B196:
$t60 = F1542::run(($l13 + 408) & 0xFFFFFFFF, $l6, ($l13 + 376) & 0xFFFFFFFF, ($l13 + 344) & 0xFFFFFFFF);
$l16 = (F1113::run(($l13 + 408) & 0xFFFFFFFF, $t60, $l7, $l16, $l15, $l17, $l18));
namespace\f865(($l13 + 408) & 0xFFFFFFFF);
B168:
namespace\__storeI64($l13 + 152, (namespace\__loadI64($l13 + 400)));
namespace\__storeI64($l13 + 144, (namespace\__loadI64($l13 + 392)));
namespace\__storeI64($l13 + 136, (namespace\__loadI64($l13 + 384)));
namespace\__storeI64($l13 + 128, (namespace\__loadI64($l13 + 376)));
namespace\__storeI64($l13 + 160, (namespace\__loadI64($l13 + 344)));
namespace\__storeI64($l13 + 168, (namespace\__loadI64($l13 + 352)));
namespace\__storeI64($l13 + 176, (namespace\__loadI64($l13 + 360)));
namespace\__storeI64($l13 + 184, (namespace\__loadI64($l13 + 368)));
namespace\__storeI64($l13 + 96, (namespace\__loadI64($l13 + 312)));
namespace\__storeI64($l13 + 104, (namespace\__loadI64($l13 + 320)));
namespace\__storeI64($l13 + 112, (namespace\__loadI64($l13 + 328)));
namespace\__storeI64($l13 + 120, (namespace\__loadI64($l13 + 336)));
$l5 = (F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l13 + 96) & 0xFFFFFFFF));
namespace\__storeI64($l13 + 72, 0);
namespace\__storeI64($l13 + 64, 0);
namespace\__storeF64($l13 + 88, $l19 + $l16);
namespace\__storeF64($l13 + 80, $l23 + $l6);
F145::run($l0, 0, ($l13 + 64) & 0xFFFFFFFF, $l3, $l5, 0, 0, ($l13 + 248) & 0xFFFFFFFF);
F961::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l13 + 3536) & 0xFFFFFFFF;
return;
B117:
namespace\f48(1354896484, 116);
namespace\__trap();
}
}
