<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1192 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($l0 + 4968) & 0xFFFFFFFF;
$l6 = 0;
if ((((namespace\__loadI64($l0 + 4968)) !== 0))) { goto B7; }
$t2 = namespace\__loadI328U($l0 + 5039);
$t3 = namespace\__loadI328U($l0 + 5037);
$l6 = $t2 | ($t3 ^ 1);
B7:
$l7 = ($l0 + 4424) & 0xFFFFFFFF;
$t4 = namespace\__loadI32($l0 + 4648);
$l8 = (namespace\__loadI64($l0 + 4656));
$t6 = namespace\__loadI32($l0 + 4672);
$l9 = (namespace\__loadI64($l0 + 4680));
$t8 = namespace\__loadF64($l0 + 4864);
$t9 = namespace\__loadF64($l0 + 4896);
$t10 = namespace\__loadF64($l0 + 4904);
$t11 = namespace\__loadI328U($l0 + 5034);
$t12 = namespace\__loadF64($l0 + 4920);
$t13 = namespace\__loadI328U($l0 + 5035);
$t14 = namespace\__loadI328U($l0 + 5036);
$t15 = namespace\__loadF64($l0 + 4928);
$t16 = namespace\__loadI32($l0 + 4624);
$l10 = (namespace\__loadI64($l0 + 4632));
F800::run($l0, $l1, $l6, $l7, (($l8 === 0)) ? 1299584 : $t4, $l8, (($l9 === 0)) ? 1299584 : $t6, $l9, $t8, $t9, $t10, $t11, $t12, $t13, $t14, $t15, ($l0 + 5016) & 0xFFFFFFFF, ($l0 + 4952) & 0xFFFFFFFF, ($l0 + 4960) & 0xFFFFFFFF, ($l0 + 5037) & 0xFFFFFFFF, $l5, ($l0 + 5038) & 0xFFFFFFFF, (($l10 === 0)) ? 1299584 : $t16, $l10, $l2, $l3, $l4);
if ((((F1196::run($l0)) === 0))) { goto B34; }
F1198::run($l0);
B34:
$t20 = namespace\__loadI32($l0 + 4792);
$l4 = (namespace\__loadI64($l0 + 4800));
$t22 = namespace\__loadI64($l0 + 4976);
$t23 = F1203::run($l0, $l7, (($l4 === 0)) ? 1299584 : $t20, $l4, $t22);
}
}
