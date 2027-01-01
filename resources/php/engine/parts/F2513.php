<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2513 {
public static function run($l0, $l1) {
F1588::run($l0, ((($l1 << (56 & 63)) | (($l1 & 65280) << (40 & 63))) | ((($l1 & 16711680) << (24 & 63)) | (($l1 & 4278190080) << (8 & 63)))) | ((((__shru64($l1, 8)) & 4278190080) | ((__shru64($l1, 24)) & 16711680)) | (((__shru64($l1, 40)) & 65280) | (__shru64($l1, 56)))));
}
}
