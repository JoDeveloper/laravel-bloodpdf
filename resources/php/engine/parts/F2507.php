<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2507 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\f182(($l7 + 312) & 0xFFFFFFFF, $l2, 1246248);
$t0 = namespace\__loadI328U($l7 + 320);
$l8 = (namespace\__loadI328U($l7 + 312));
$l9 = (($l8 === 1)) ? $t0 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
if ((($l8 < 2))) { goto B14; }
namespace\f178(($l7 + 312) & 0xFFFFFFFF);
B14:
if (((($l9 & 1) === 0))) { goto B19; }
namespace\f182(($l7 + 392) & 0xFFFFFFFF, $l2, 1247304);
namespace\f182(($l7 + 256) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1246248);
$t4 = namespace\__loadI328U($l7 + 264);
$l2 = (namespace\__loadI328U($l7 + 256));
$l8 = (($l2 === 1)) ? $t4 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
if ((($l2 < 2))) { goto B29; }
namespace\f178(($l7 + 256) & 0xFFFFFFFF);
B29:
if (($l8 & 1)) { goto B35; }
if ((((namespace\__loadI328U($l7 + 392)) < 2))) { goto B19; }
goto B34;
B35:
namespace\f182(($l7 + 200) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1246320);
F223::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 200) & 0xFFFFFFFF, 1244976, $l4, $l4, 1244976);
namespace\__storeI64($l7 + 384, (namespace\__loadI64($l7 + 24)));
namespace\__storeI64($l7 + 376, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l7 + 368, (namespace\__loadI64($l7 + 8)));
if ((((namespace\__loadI328U($l7 + 200)) < 2))) { goto B51; }
namespace\f178(($l7 + 200) & 0xFFFFFFFF);
B51:
namespace\f182(($l7 + 144) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1245240);
$l10 = (namespace\f195(($l7 + 144) & 0xFFFFFFFF, 8.0));
if ((((namespace\__loadI328U($l7 + 144)) < 2))) { goto B60; }
namespace\f178(($l7 + 144) & 0xFFFFFFFF);
B60:
namespace\f182(($l7 + 32) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1245840);
namespace\f182(($l7 + 88) & 0xFFFFFFFF, $l3, 1245840);
$l11 = (namespace\f195(($l7 + 88) & 0xFFFFFFFF, 12.0));
if ((((namespace\__loadI328U($l7 + 88)) < 2))) { goto B70; }
namespace\f178(($l7 + 88) & 0xFFFFFFFF);
B70:
$l11 = (namespace\f195(($l7 + 32) & 0xFFFFFFFF, $l11));
if ((((namespace\__loadI328U($l7 + 32)) < 2))) { goto B78; }
namespace\f178(($l7 + 32) & 0xFFFFFFFF);
B78:
if (((($l6 & 1) === 0))) { goto B84; }
$t25 = namespace\__loadF64($l1 + 8);
$t26 = namespace\__loadF64($l1 + 24);
F204::run($l0, ($l7 + 368) & 0xFFFFFFFF, $l5, ($l11 * (0.5)) + ($l10 + ($t25 + $t26)), 1247160, ($l7 + 392) & 0xFFFFFFFF, $l3, 12.0, 1247520);
if ((((namespace\__loadI64($l7 + 384)) < 1))) { goto B90; }
namespace\f64(($l7 + 368) & 0xFFFFFFFF);
B90:
if ((((namespace\__loadI328U($l7 + 392)) >= 2))) { goto B34; }
goto B19;
B84:
$t31 = namespace\__loadF64($l1);
F204::run($l0, ($l7 + 368) & 0xFFFFFFFF, $t31 - $l10, $l5, 1244592, ($l7 + 392) & 0xFFFFFFFF, $l3, 12.0, 1247520);
if ((((namespace\__loadI64($l7 + 384)) < 1))) { goto B103; }
namespace\f64(($l7 + 368) & 0xFFFFFFFF);
B103:
if ((((namespace\__loadI328U($l7 + 392)) < 2))) { goto B19; }
B34:
namespace\f178(($l7 + 392) & 0xFFFFFFFF);
B19:
$__bloodpdfEngineG0 = ($l7 + 448) & 0xFFFFFFFF;
}
}
