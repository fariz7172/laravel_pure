<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared("
            CREATE TABLE `devicelog` (
              `id` int(10) NOT NULL AUTO_INCREMENT,
              `log_date` datetime DEFAULT NULL,
              `modul` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Daftaruser - DeleteUser',
              `desc` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'data Json yang dikrim',
              `status` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'berhasil atau gagal',
              PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            CREATE TABLE `tbl_deviceevent` (
              `TM_EVENT` datetime NOT NULL,
              `DEVICESN` varchar(15) NOT NULL DEFAULT '',
              `MODELNAME` varchar(30) DEFAULT '',
              `useduser` int(11) DEFAULT NULL,
              `usedfp` int(11) DEFAULT NULL,
              `usedcard` int(11) DEFAULT NULL,
              `usedpwd` int(11) DEFAULT NULL,
              `usedlog` int(11) DEFAULT NULL,
              `usednewlog` int(11) DEFAULT NULL,
              `firmware` varchar(30) DEFAULT '',
              `devicetime` datetime DEFAULT NULL,
              `flag` int(1) DEFAULT '0',
              PRIMARY KEY (`TM_EVENT`,`DEVICESN`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;

            CREATE TABLE `tbl_userlog` (
              `REC_INDEX` bigint(20) NOT NULL AUTO_INCREMENT,
              `USER_ADDR` int(15) DEFAULT NULL,
              `TM_EVENT` datetime DEFAULT NULL,
              `DEVICESN` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `IMGPATH` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `devicetype` int(11) DEFAULT NULL,
              `card` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '',
              `stat` tinyint(4) DEFAULT '0' COMMENT '0=Normal, 1=expired',
              `flag` int(1) DEFAULT '0' COMMENT '0= Belum Send Data, 1= SudahSend Data',
              `scan_method` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '',
              PRIMARY KEY (`REC_INDEX`),
              UNIQUE KEY `tbl_userlog_unique1` (`USER_ADDR`,`TM_EVENT`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            CREATE TABLE `tbl_userreg` (
              `USER_ADDR` int(11) DEFAULT NULL,
              `description` varchar(1000) DEFAULT NULL,
              `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            CREATE TABLE `tbl_usersdata` (
              `fid` int(10) unsigned DEFAULT '0',
              `Type` tinyint(4) DEFAULT '0' COMMENT '0:bmp, 1:jpeg, 2:gif, 3:tiff, 4:png, 5:MPEG, 6:AVI',
              `Picture` mediumblob,
              `FaceNo` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '',
              `Fp` varchar(10000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              UNIQUE KEY `fid` (`fid`,`Type`,`FaceNo`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='v1';
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_usersdata');
        Schema::dropIfExists('tbl_userreg');
        Schema::dropIfExists('tbl_userlog');
        Schema::dropIfExists('tbl_deviceevent');
        Schema::dropIfExists('devicelog');
    }
};
