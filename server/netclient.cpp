#include "netclient.h"

NetClient::NetClient(QObject *parent)
    : QObject{parent}
{
    tcpSoccket = new QTcpSocket(this);
    connect(tcpSoccket, &QTcpSocket::readyRead, this, &NetClient::readData);
}

NetClient::~NetClient()
{
    delete tcpSoccket;
    tcpSoccket = nullptr;
}
// void NetClient::readData()
// {

// }
