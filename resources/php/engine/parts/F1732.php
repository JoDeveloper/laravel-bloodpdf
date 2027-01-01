<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1732 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 3856) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
namespace\__fill($__bloodpdfEngineM, ($l3 + 2848) & 0xFFFFFFFF, 0, 288);
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1) === 0))) { goto B10; }
$l5 = (F359::run(($l1 + 3200) & 0xFFFFFFFF, $l2));
if (((($l5 & 255) !== 1))) { goto B16; }
$l4 = (namespace\__loadI32($l1 + 4152));
$l6 = (namespace\__loadI64($l1 + 4160));
$l5 = (F1721::run((($l6 === 0)) ? 1299392 : $l4, $l6, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B16; }
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
$l2 = ($l4 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF;
$t9 = namespace\__loadI32($l2 + 80);
namespace\__storeF64($l0 + 16, ((float)$t9) * (0.75));
$t10 = namespace\__loadI32($l2 + 76);
namespace\__storeF64($l0 + 8, ((float)$t10) * (0.75));
$l4 = 1;
goto B10;
B16:
$l1 = ($l1 + 3712) & 0xFFFFFFFF;
F277::run(($l3 + 3752) & 0xFFFFFFFF, $l1, $l2, 0);
if ((((namespace\__loadI328U($l3 + 3752)) === 0))) { goto B43; }
$l2 = ($l3 + 3760) & 0xFFFFFFFF;
goto B42;
B43:
F278::run(($l3 + 3720) & 0xFFFFFFFF, $l1, $l2);
if ((((namespace\__loadI328U($l3 + 3720)) === 0))) { goto B53; }
namespace\__storeI64($l3 + 3392, (namespace\__loadI64($l3 + 3744)));
namespace\__storeI64($l3 + 3384, (namespace\__loadI64($l3 + 3736)));
namespace\__storeI64($l3 + 3376, (namespace\__loadI64($l3 + 3728)));
namespace\__copy($__bloodpdfEngineM, (($l3 + 3256) & 0xFFFFFFFF) | 1, ($l3 + 3369) & 0xFFFFFFFF, 103);
goto B52;
B53:
namespace\f65(($l3 + 8) & 0xFFFFFFFF, $l2);
$l5 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 3712, $l5);
namespace\__storeI64($l3 + 3704, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l3 + 3696, (namespace\__loadI64($l3 + 8)));
if (((F279::run(($l3 + 3696) & 0xFFFFFFFF)) & 1)) { goto B76; }
if ((($l5 < 1))) { goto B51; }
$l2 = ($l3 + 3696) & 0xFFFFFFFF;
goto B75;
B76:
$t24 = F280::run(($l3 + 3696) & 0xFFFFFFFF);
F281::run(($l3 + 3496) & 0xFFFFFFFF, $l1, $t24, ($l3 + 3696) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI328U($l3 + 3496)) === 0))) { goto B87; }
if ((($l5 < 1))) { goto B91; }
namespace\f64(($l3 + 3696) & 0xFFFFFFFF);
B91:
namespace\__copy($__bloodpdfEngineM, ($l3 + 3600) & 0xFFFFFFFF, ($l3 + 3504) & 0xFFFFFFFF, 96);
$l2 = ($l3 + 3600) & 0xFFFFFFFF;
goto B42;
B87:
F282::run(($l3 + 3256) & 0xFFFFFFFF, 0, ($l3 + 3696) & 0xFFFFFFFF);
if (((namespace\__loadI328U($l3 + 3256)))) { goto B101; }
$l2 = (namespace\__loadI328U($l3 + 3264));
namespace\__copy($__bloodpdfEngineM, ($l3 + 3369) & 0xFFFFFFFF, ($l3 + 3265) & 0xFFFFFFFF, 103);
if ((($l5 < 1))) { goto B108; }
namespace\f64(($l3 + 3696) & 0xFFFFFFFF);
B108:
namespace\__storeI328($l3 + 3256, $l2);
namespace\__copy($__bloodpdfEngineM, (($l3 + 3256) & 0xFFFFFFFF) | 1, ($l3 + 3369) & 0xFFFFFFFF, 103);
$t32 = $l2;
if ($t32 === 0) { goto B41; } elseif ($t32 === 1) { goto B52; } else { goto B74; }
B101:
$l2 = ($l3 + 3264) & 0xFFFFFFFF;
namespace\__storeI64($l3 + 3488, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l3 + 3480, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l3 + 3472, (namespace\__loadI64($l2)));
$l2 = ($l3 + 3472) & 0xFFFFFFFF;
if ((($l5 < 1))) { goto B75; }
namespace\f64(($l3 + 3696) & 0xFFFFFFFF);
B75:
namespace\f64($l2);
goto B51;
B74:
F262::run(($l3 + 3256) & 0xFFFFFFFF);
goto B51;
B52:
namespace\__storeI64($l3 + 3152, (namespace\__loadI64($l3 + 3280)));
namespace\__storeI64($l3 + 3144, (namespace\__loadI64($l3 + 3272)));
namespace\__storeI64($l3 + 3136, (namespace\__loadI64($l3 + 3264)));
F1389::run(($l3 + 2848) & 0xFFFFFFFF, ($l3 + 3136) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 3152)) < 1))) { goto B143; }
namespace\f64(($l3 + 3136) & 0xFFFFFFFF);
B143:
namespace\__copy($__bloodpdfEngineM, ($l3 + 2568) & 0xFFFFFFFF, ($l3 + 2848) & 0xFFFFFFFF, 280);
$l5 = (namespace\__loadI64($l3 + 3128));
if (((($l5 & 255) !== 1))) { goto B150; }
$l4 = 1;
F1390::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 2568) & 0xFFFFFFFF, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF), 1);
F318::run(($l3 + 2568) & 0xFFFFFFFF);
$l7 = (namespace\__loadF64($l3 + 2536));
$l8 = (namespace\__loadF64($l3 + 2544));
$l5 = (namespace\__loadI64($l3 + 2552));
F1391::run(($l3 + 32) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 32, $l5);
namespace\__storeI64($l0 + 24, 1);
namespace\__storeF64($l0 + 16, (($l8 > (0.0))) ? $l8 : (100.0));
namespace\__storeF64($l0 + 8, (($l7 > (0.0))) ? $l7 : (100.0));
goto B10;
B150:
F318::run(($l3 + 2848) & 0xFFFFFFFF);
B51:
$l4 = 0;
goto B10;
B42:
namespace\__copy($__bloodpdfEngineM, ($l3 + 3376) & 0xFFFFFFFF, $l2, 96);
namespace\__copy($__bloodpdfEngineM, (($l3 + 3256) & 0xFFFFFFFF) | 1, ($l3 + 3369) & 0xFFFFFFFF, 103);
B41:
namespace\__copy($__bloodpdfEngineM, ($l3 + 3160) & 0xFFFFFFFF, ($l3 + 3264) & 0xFFFFFFFF, 96);
$l2 = (namespace\__loadI32($l3 + 3236));
$l1 = (namespace\__loadI32($l3 + 3240));
F361::run(($l3 + 3160) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeF64($l0 + 16, ((float)$l1) * (0.75));
namespace\__storeF64($l0 + 8, ((float)$l2) * (0.75));
$l4 = 1;
B10:
namespace\__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 3856) & 0xFFFFFFFF;
}
}
