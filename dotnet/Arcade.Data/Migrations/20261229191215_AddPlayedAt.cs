using System;
using Microsoft.EntityFrameworkCore.Migrations;

#nullable disable

namespace Arcade.Data.Migrations
{
    /// <inheritdoc />
    public partial class AddPlayedAt : Migration
    {
        /// <inheritdoc />
        protected override void Up(MigrationBuilder migrationBuilder)
        {
            migrationBuilder.AddColumn<DateTimeOffset>(
                name: "PlayedAt",
                table: "Rounds",
                type: "TEXT",
                nullable: true);
        }

        /// <inheritdoc />
        protected override void Down(MigrationBuilder migrationBuilder)
        {
            migrationBuilder.DropColumn(
                name: "PlayedAt",
                table: "Rounds");
        }
    }
}
